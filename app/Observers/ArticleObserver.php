<?php
namespace App\Observers;

use App\Models\Article;
use Illuminate\Support\Str;

class ArticleObserver{
    public function generateUniqueSlug(Article $article):string{
        $slug = Str::slug($article->title);
        
        $slug .= '-' . date('YmdHis');
        return $slug;
    }
   public function creating(Article $article)
    {
        if (empty($article->slug)) {
            $article->slug = $this->generateUniqueSlug($article);
        }
    }

    public function updating(Article $article)
    {
        if ($article->isDirty('title') || empty($article->slug)) {
            $article->slug = $this->generateUniqueSlug($article);
        }
    }
}