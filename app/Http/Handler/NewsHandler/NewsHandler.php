<?php

namespace App\Http\Handler\NewsHandler;

use App\Helpers\UploadHelper;
use App\Repositories\News\NewsRepository;
use Illuminate\Http\UploadedFile;

class NewsHandler
{
    protected $newsRepo;

    public function __construct(NewsRepository $newsRepository)
    {
        $this->newsRepo = $newsRepository;
    }

    public function handleCreateNews(array $data)
    {
        $data['published'] = $data['published'] ?? false;
        $data['user_id'] = auth()->id();
        
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $data['image'] = UploadHelper::uploadImage($data['image'], 'news');
        }

        return $this->newsRepo->store($data);
    }

    public function handleUpdateNews(mixed $id, array $data)
    {
        $news = $this->newsRepo->getById($id);

        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            if ($news->image) {
                UploadHelper::deleteFile($news->image);
            }
            $data['image'] = UploadHelper::uploadImage($data['image'], 'news');
        }

        $this->newsRepo->update($id, $data);
        return $this->newsRepo->getById($id);
    }

    public function handleDeleteNews(mixed $id)
    {
        $news = $this->newsRepo->getById($id);

        if ($news->image) {
            UploadHelper::deleteFile($news->image);
        }

        return $this->newsRepo->delete($id);
    }

    public function handleForceDeleteNews(mixed $id)
    {
        $news = $this->newsRepo->getById($id);

        if ($news->image) {
            UploadHelper::deleteFile($news->image);
        }

        return $this->newsRepo->forceDelete($id);
    }

    public function handleNewsStats()
    {
        $totalNews = $this->newsRepo->getAll();
        $publishedNews = $this->newsRepo->getWithFilters(['published' => true]);
        $draftNews = $this->newsRepo->getWithFilters(['published' => false]);
        $trashNews = $this->newsRepo->getTrashed(999);

        return [
            'total' => $totalNews->count(),
            'published' => $publishedNews->count(),
            'draft' => $draftNews->count(),
            'trashed' => $trashNews->total()
        ];
    }
}