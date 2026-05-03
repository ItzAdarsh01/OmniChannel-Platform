<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Ticket;
use App\Models\TwitterSocialMedia;

use Carbon\Carbon;

class FetchTwitterMentions extends Command
{
    protected $signature = 'twitter:fetch-mentions';
    protected $description = 'Fetch Twitter mentions and store them as tickets';

    public function handle()
    {
        $latestaccount= TwitterSocialMedia::latest()->first();
        $bearerToken = $latestaccount?->bearer_token_twitter;
        //config('services.twitter.bearer_token');
        $username = $latestaccount?->username;
       //config('services.twitter.username');

    //    dd(generateNumericUUIDSocialMedia());
        // Step 1: Get User ID from username
        $userResponse = Http::timeout(30)->withToken($bearerToken)->get("https://api.twitter.com/2/users/by/username/{$username}");

        if ($userResponse->failed()) {
            $this->error('Failed to get user ID');
            //dd($userResponse->json());
            return;
        }

        $userId = $userResponse->json('data.id');

        // Step 2: Get Mentions of user
        $mentionsResponse = Http::timeout(30)->withToken($bearerToken)
            ->get("https://api.twitter.com/2/users/{$userId}/mentions", [
                'max_results' => 100,
                'tweet.fields' => 'created_at,author_id',
                'expansions' => 'author_id',
                'user.fields' => 'username',
            ]);

        if ($mentionsResponse->failed()) {
            $this->error('Failed to fetch mentions');
            return;
        }

        $tweets = $mentionsResponse->json('data') ?? [];
        $users = collect($mentionsResponse->json('includes.users') ?? []);

        
        foreach ($tweets as $tweet) {
             
            $author = $users->firstWhere('id', $tweet['author_id']);
            $username = $author['username'] ?? 'unknown';
            //dd($username);
            Ticket::updateOrCreate([
                'complain_no' => generateNumericUUIDSocialMedia(),
                'twitter_id' => $tweet['id'],
                'username' => $username,
                'content' => $tweet['text'],
                'tweeted_at' => Carbon::parse($tweet['created_at']),
            ]);
        }

        $this->info("Fetched and stored " . count($tweets) . " mentions.");
    }
}
