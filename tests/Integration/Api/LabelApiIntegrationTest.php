<?php

declare(strict_types=1);

namespace LapostaApi\Tests\Integration\Api;

use LapostaApi\Exception\ApiException;
use LapostaApi\Query\MemberListQuery;
use LapostaApi\Tests\Integration\BaseIntegrationTestCase;

class LabelApiIntegrationTest extends BaseIntegrationTestCase
{
    /** @var int[] */
    private array $createdLabelIds = [];
    private ?string $createdMemberId = null;

    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();
        self::setListIdForTests('label');
    }

    public static function tearDownAfterClass(): void
    {
        parent::tearDownAfterClass();
        self::cleanupListForTests();
    }

    protected function tearDown(): void
    {
        if ($this->createdMemberId !== null) {
            try {
                $this->laposta->memberApi()->delete(self::$listIdForTests, $this->createdMemberId);
            } catch (ApiException $e) {
                fwrite(STDERR, 'Cleanup error (member): ' . $e->getMessage() . "\n");
            }
        }

        foreach ($this->createdLabelIds as $labelId) {
            try {
                $this->laposta->labelApi()->delete(self::$listIdForTests, $labelId, true);
            } catch (ApiException $e) {
                // Already deleted by the test.
            }
        }

        parent::tearDown();
    }

    private function createLabel(string $name, ?string $color = null): array
    {
        $data = ['name' => $name];
        if ($color !== null) {
            $data['color'] = $color;
        }

        $response = $this->laposta->labelApi()->create(self::$listIdForTests, $data);
        $this->createdLabelIds[] = $response['label']['label_id'];

        return $response['label'];
    }

    /**
     * The key of the labels in the `custom_fields` of a member: the custom_name of the labels field.
     */
    private function labelsFieldName(): string
    {
        $fields = $this->laposta->fieldApi()->all(self::$listIdForTests);
        foreach ($fields['data'] as $entry) {
            if (($entry['field']['datatype'] ?? null) === 'labels') {
                return $entry['field']['custom_name'];
            }
        }

        $this->fail('The list has no labels field after creating a label.');
    }

    private function sortedLabels(array $member, string $fieldName): array
    {
        $labels = $member['member']['custom_fields'][$fieldName] ?? [];
        $labels = is_array($labels) ? $labels : [];
        sort($labels);

        return $labels;
    }

    public function testLabelLifecycle(): void
    {
        $name = 'Label ' . $this->generateRandomString(8);
        $label = $this->createLabel($name, 'green');

        $this->assertIsInt($label['label_id']);
        $this->assertSame($name, $label['name']);
        $this->assertSame('green', $label['color']);
        $this->assertSame('active', $label['state']);

        // Creating the same name again (other casing) returns the existing label.
        $again = $this->laposta->labelApi()->create(self::$listIdForTests, ['name' => strtoupper($name)]);
        $this->assertSame($label['label_id'], $again['label']['label_id']);

        $fetched = $this->laposta->labelApi()->get(self::$listIdForTests, $label['label_id']);
        $this->assertSame($name, $fetched['label']['name']);

        $newName = $name . ' renamed';
        $updated = $this->laposta->labelApi()->update(
            self::$listIdForTests,
            $label['label_id'],
            ['name' => $newName, 'color' => 'blue'],
        );
        $this->assertSame($label['label_id'], $updated['label']['label_id']);
        $this->assertSame($newName, $updated['label']['name']);
        $this->assertSame('blue', $updated['label']['color']);

        $all = $this->laposta->labelApi()->all(self::$listIdForTests);
        $ids = array_map(static fn(array $entry) => $entry['label']['label_id'], $all['data']);
        $this->assertContains($label['label_id'], $ids);

        $deleted = $this->laposta->labelApi()->delete(self::$listIdForTests, $label['label_id']);
        $this->assertSame('deleted', $deleted['label']['state']);

        try {
            $this->laposta->labelApi()->get(self::$listIdForTests, $label['label_id']);
            $this->fail('Expected an ApiException for a deleted label');
        } catch (ApiException $e) {
            $this->assertSame(400, $e->getHttpStatus());
            $this->assertSame(203, $e->getErrorCode());
        }
    }

    public function testMemberLabels(): void
    {
        $suffix = $this->generateRandomString(6);
        $customer = 'Customer ' . $suffix;
        $lead = 'Lead ' . $suffix;
        $this->createLabel($customer);
        $this->createLabel($lead);
        $fieldName = $this->labelsFieldName();

        $member = $this->laposta->memberApi()->create(self::$listIdForTests, [
            'email' => 'labels-' . strtolower($suffix) . '@example.com',
            'ip' => '198.51.100.10',
            'add_labels' => [$customer, $lead],
        ]);
        $this->createdMemberId = $member['member']['member_id'];
        $this->assertSame([$customer, $lead], $this->sortedLabels($member, $fieldName));

        // remove_labels keeps the other labels
        $member = $this->laposta->memberApi()->update(
            self::$listIdForTests,
            $this->createdMemberId,
            ['remove_labels' => [$lead]],
        );
        $this->assertSame([$customer], $this->sortedLabels($member, $fieldName));

        // The labels field in custom_fields replaces all labels
        $member = $this->laposta->memberApi()->update(
            self::$listIdForTests,
            $this->createdMemberId,
            ['custom_fields' => [$fieldName => [$lead]]],
        );
        $this->assertSame([$lead], $this->sortedLabels($member, $fieldName));

        // The member listing filters on a label, in one response and in pages
        $query = MemberListQuery::create()->withLabel($lead);
        $listed = $this->laposta->memberApi()->all(self::$listIdForTests, $query);
        $this->assertSame(
            [$this->createdMemberId],
            array_map(static fn(array $entry) => $entry['member']['member_id'], $listed['data']),
        );

        $page = $this->laposta->memberApi()->page(self::$listIdForTests, $query->withLimit(10));
        $this->assertCount(1, $page->items());
        $this->assertFalse($page->hasMore());
        $this->assertSame(10, $page->pagination()['limit']);

        // An empty value for the labels field removes all labels
        $member = $this->laposta->memberApi()->update(
            self::$listIdForTests,
            $this->createdMemberId,
            ['custom_fields' => [$fieldName => '']],
        );
        $this->assertSame([], $this->sortedLabels($member, $fieldName));
    }

    public function testUnknownLabelIsRefused(): void
    {
        $this->createLabel('Known ' . $this->generateRandomString(6));

        try {
            $this->laposta->memberApi()->create(self::$listIdForTests, [
                'email' => 'unknown-label-' . strtolower($this->generateRandomString(6)) . '@example.com',
                'ip' => '198.51.100.10',
                'add_labels' => ['No such label ' . $this->generateRandomString(6)],
            ]);
            $this->fail('Expected an ApiException for an unknown label');
        } catch (ApiException $e) {
            $this->assertSame(400, $e->getHttpStatus());
            $this->assertSame(203, $e->getErrorCode());
        }
    }
}
