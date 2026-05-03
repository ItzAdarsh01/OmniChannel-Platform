<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Atymic\Twitter\Facade\Twitter;

class RegisterTwitterWebhook extends Command
{
    // Usage: php artisan twitter:register
    protected $signature = 'twitter:register';
    protected $description = 'Register the Webhook and Subscribe the CRM account to X activities';

    public function handle()
    {
        $env = env('X_WEBHOOK_ENV', 'production'); // Your dev environment label
        $webhookUrl = 'https://dgvclcrm.cyfuture.cloud/api/twitter/webhook';

        $this->info("Starting Registration for environment: {$env}");

        try {
            // 1. Register the Webhook
            $this->comment("Step 1: Registering Webhook URL...");
            $response = Twitter::forApiV1()->setWebhook($env, $webhookUrl);
            $this->info("Webhook registered successfully! ID: " . ($response->id ?? 'N/A'));

            // 2. Subscribe the account
            $this->comment("Step 2: Subscribing current account to events...");
            // This tells X to start sending events for the account associated with your ACCESS_TOKEN
            Twitter::forApiV1()->post("account_activity/all/{$env}/subscriptions");
            
            $this->info("Success! Your CRM is now listening for Twitter mentions.");

        } catch (\Exception $e) {
            $this->error("Error: " . $e->getMessage());
            $this->line("Tip: Ensure your UAT server is live and the GET route for CRC check is working.");
        }
    }
}