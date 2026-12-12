<?php

// examples/config-example.php
// Copy this file to config.php in the same directory (examples/) and set the values

return [
    'LP_EX_API_KEY' => '',

    // Automation examples
    'LP_EX_AUTOMATION_ID' => '',
    'LP_EX_AUTOMATION_STATUS' => '', // Optional filter for automation/all.php: active or inactive

    // Campaign examples
    'LP_EX_CAMPAIGN_ID' => '',
    'LP_EX_CAMPAIGN_ID_TO_DELETE' => '',
    'LP_EX_CAMPAIGN_ID_TO_SEND' => '',
    'LP_EX_CAMPAIGN_TEST_EMAIL' => '', // e.g. example@domain.com
    'LP_EX_APPROVED_SENDER_ADDRESS' => '',

    // Label examples
    'LP_EX_LABEL_ID' => '', // A number; requires corresponding LIST_ID
    'LP_EX_LABEL_ID_TO_DELETE' => '', // Requires corresponding LIST_ID
    'LP_EX_LABEL_DELETE_FORCE' => '', // true to delete a label that is still in use

    // List examples
    'LP_EX_LIST_ID' => '',
    'LP_EX_LIST_ID_TO_DELETE' => '',
    'LP_EX_LIST_ID_TO_PURGE_MEMBERS_FROM' => '', // List to purge members from

    // Field examples
    'LP_EX_FIELD_ID' => '',
    'LP_EX_FIELD_ID_TO_DELETE' => '',

    // Member examples
    'LP_EX_MEMBER_ID' => '', // Requires corresponding LIST_ID
    'LP_EX_MEMBER_ID_TO_DELETE' => '', // Requires corresponding LIST_ID
    'LP_EX_LABEL_NAME_TO_ADD' => '', // For member/labels.php: name of a label of the list
    'LP_EX_LABEL_NAME_TO_REMOVE' => '', // Optional, for member/labels.php
    'LP_EX_MEMBER_STATE' => '', // Optional filter for member/all-paged.php: active, unsubscribed or cleaned
    'LP_EX_MEMBER_LABEL' => '', // Optional filter for member/all-paged.php: name of a label
    'LP_EX_MEMBER_SEARCH' => '', // Optional filter for member/all-paged.php
    'LP_EX_MEMBER_PAGE_LIMIT' => '', // Optional page size for member/all-paged.php (default 100, max 1000)
    'LP_EX_MEMBER_MAX_PAGES' => '', // Optional, for member/all-paged.php (default 3)

    // Partner examples
    'LP_EX_PARTNER_API_KEY' => '', // A partner API key, for partner/accounts.php

    // Segment examples
    'LP_EX_SEGMENT_ID' => '', // Requires corresponding LIST_ID
    'LP_EX_SEGMENT_ID_TO_DELETE' => '', // Requires corresponding LIST_ID

    // Webhook examples
    'LP_EX_WEBHOOK_TARGET_URL' => '', // Requires corresponding LIST_ID
    'LP_EX_WEBHOOK_ID' => '', // Requires corresponding LIST_ID
    'LP_EX_WEBHOOK_ID_TO_DELETE' => '', // Requires corresponding LIST_ID

    // Note: Ensure the IDs used (LP_EX_CAMPAIGN_ID, LP_EX_LIST_ID, etc.) correspond to actual entities in
    // your Laposta account for the examples to work correctly.
    // For deletion/update examples, use IDs of entities you are willing to modify or delete.
];
