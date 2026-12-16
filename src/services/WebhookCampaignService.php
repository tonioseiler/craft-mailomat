<?php

namespace furbo\craftmailomat\services;

use Craft;
use craft\base\Component;
use furbo\craftmailomat\CraftMailomat;
use putyourlightson\campaign\Campaign;

class WebhookCampaignService extends Component
{


    public function verifyApiKey(): bool
    {
        $key = Craft::$app->request->getParam('key');
        $apiKey = Campaign::$plugin->settings->getApiKey();

        if (!is_string($key) || empty($apiKey) || !hash_equals($apiKey, $key)) {
            return false;
        }

        return true;
    }

    public function callWebhook(string $event, string $email = null): bool
    {
        CraftMailomat::$plugin->log('Webhook request: {event}', ['event' => $event]);

        if ($email === null) {
            return true;
        }

        $contact = Campaign::$plugin->contacts->getContactByEmail($email);

        if ($contact === null) {
            return true;
        }

        switch ($event) {
            case 'complained':
                Campaign::$plugin->webhook->complain($contact);
                break;
            case 'failure_perm':
                Campaign::$plugin->webhook->bounce($contact);
                break;
            case 'unsubscribed':
                Campaign::$plugin->webhook->unsubscribe($contact);
                break;
        }

        return true;

    }
}