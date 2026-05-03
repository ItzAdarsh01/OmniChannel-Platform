<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\FacebookPost;
use App\Models\FacebookComment;
use App\Models\FacebookReply;

class FacebookController extends Controller
{
    private $pageToken = "EAAZAeX5bF7ZC0BRTZAZB24VlJG85HZATLpIl11hp6ZAtX3Oz0BE7jb6ZBSbxqNoV69PgDEixiWMLQIjspBz4yfoE9iU4ZCOPsvk78KEwmBliEBE8YUNg2OJ2B4kg6PRtppLCadjySuwtKvQHAqMlZBKgL2WjL16b6ZBKyrm3Rzrb7HfHaOU3MdHNkOrVxGasCfpH7RdpCgsZC5ZB8nz65DJI7YmS5Pp7fCm1MkdUjOOtDj9x3iUM";

    //  Sync Posts
    public function syncPosts()
    {
        $res = Http::get("https://graph.facebook.com/v25.0/me/posts", [
            'access_token' => $this->pageToken,

        ])->json();

        // dd($res);

        foreach ($res['data'] ?? [] as $p) {
            //  Skip posts without message (story posts)
            if (empty($p['message'])) {
                continue;
            }
            FacebookPost::updateOrCreate(
                ['fb_post_id' => $p['id']],
                [
                    'message' => $p['message'] ?? null,
                    'created_time' => isset($p['created_time'])
                ? \Carbon\Carbon::parse($p['created_time'])->format('Y-m-d H:i:s')
                : null,
                ]
            );
        }

        return redirect()->back()->with('success','Posts synced');
    }

    //  Sync Comments
    public function syncComments($postId)
    {
        $res = Http::get("https://graph.facebook.com/v25.0/$postId/comments", [
            'access_token' => $this->pageToken,
        ])->json();

        if (isset($res['error'])) {
        return back()->with('error', $res['error']['message']);
    }

        foreach ($res['data'] ?? [] as $c) {

            FacebookComment::updateOrCreate(
                ['fb_comment_id' => $c['id']],
                [
                    'fb_post_id'   => $postId,
                    'from_name'    => $c['from']['name'] ?? null,
                    'from_id'      => $c['from']['id'] ?? null,
                    'message'      => $c['message'] ?? null,
                    'created_time' => isset($c['created_time'])
                ? \Carbon\Carbon::parse($c['created_time'])->format('Y-m-d H:i:s')
                : null,
                ]
            );
            $comment = FacebookComment::where('fb_comment_id', $c['id'])->first();

            if (!$comment->status) {
                $comment->status = 'open';
                $comment->save();
            }

            foreach ($c['comments']['data'] ?? [] as $r) {
                FacebookReply::updateOrCreate(
                    ['fb_reply_id' => $r['id']],
                    [
                        'fb_comment_id' => $c['id'],
                        'message'       => $r['message'] ?? null,
                        'created_time'  => isset($r['created_time'])
                            ? \Carbon\Carbon::parse($r['created_time'])->format('Y-m-d H:i:s')
                            : null,
                    ]
                );
            }
        }

        return redirect()->back()->with('success','Comments synced');
    }

    //  Get Posts (FROM DB)
    public function getPosts()
    {
        $posts = FacebookPost::withCount([
        'comments as open_comments_count' => function ($query) {
            $query->where('status', 'open');
        }
    ])->latest()->get();

    return view('facebook.posts', compact('posts'));
    }

    //  Get Comments (FROM DB)
    public function getComments($postId)
    {
        $comments = FacebookComment::where('fb_post_id', $postId)
            ->where('status', 'open') //  hide replied
            ->with('replies')
            ->latest()
            ->get();

        // dd($comments->count());

        return view('facebook.comments', compact('comments', 'postId'));
    }

    //  Reply
    public function replyComment(Request $request)
    {
        $request->validate([
            'comment_id' => 'required',
            'message'    => 'required|string|max:1000'
        ]);

        $commentId = $request->comment_id;

        $api = Http::post("https://graph.facebook.com/v25.0/$commentId/comments", [
            'message' => $request->message,
            'access_token' => $this->pageToken
        ])->json();

        if (!empty($api['id'])) {

            FacebookReply::create([
                'fb_reply_id'   => $api['id'],
                'fb_comment_id' => $commentId,
                'message'       => $request->message,
                'created_time'  => now(),
            ]);

            //  MARK AS REPLIED
            FacebookComment::where('fb_comment_id', $commentId)
                ->update(['status' => 'replied']);
        }

        return back()->with('success','Reply sent');
    }
}