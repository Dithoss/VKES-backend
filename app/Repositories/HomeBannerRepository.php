<?php

namespace App\Repositories;

use App\Helpers\QueryFilterHelper;
use App\Interfaces\HomeBannerInterface;
use App\Models\HomeBanner;
use Illuminate\Http\Request;

class HomeBannerRepository extends BaseRepository implements HomeBannerInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(HomeBanner $model)
    {
        $this->model = $model;
    }

    public function getActiveBanners()
    {
        return $this->model->where('is_active', true)
            ->orderBy('sorting_number', 'asc')
            ->get();
    }

    public function customPaginate(Request $request, int $perPage = 10)
    {
        $sortByDate = in_array($request->get('sort'), ['asc', 'desc']) ? $request->get('sort') : 'asc';

        return $this->model
            ->when(!empty($request->get('search')), function ($query) use ($request) {
                QueryFilterHelper::applyFilters(
                    $query,
                    ['search' => $request->get('search')],
                    ['title', 'description']
                );
            })
            ->orderBy('sorting_number', 'asc')
            ->orderBy('title', $sortByDate === 'asc' ? 'asc' : 'desc')
            ->paginate($perPage);
    }
}
