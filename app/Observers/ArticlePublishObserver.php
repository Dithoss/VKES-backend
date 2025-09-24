<?php
namespace App\Observers;

use App\Models\Article;

class ArticlePublishObserver
{
    public function saving(Article $article)
    {
        if ($article->published && is_null($article->published_at)) {
            $article->published_at = now();
        }

        if (!$article->published) {
            $article->published_at = null;
        }
    }
}
