<?php

namespace App\Blocks\List;

use System\Core\BaseBlock;
use App\Models\PostsModel;

class ListBlock extends BaseBlock
{
    protected $limit;
    protected $novelModel;
    protected $ratingModel;
    public function __construct()
    {
        $this->novelModel   = new PostsModel('novel');
        $this->ratingModel  = new PostsModel('rating');
        $this->setLabel('List Block');
        $this->setName('List');
        $this->setProps([
            'layout'          => 'list',
            'fields'          => '*',
            'where'           => '',
            'params'          => [],
            'orderby'         => 'created_at DESC',
            'limit'           => 48,
            'title'           => 'Truyện đã lưu',
            'show_read_more'  => false,
            'show_pagination' => false,
            'show_list'       => false,
            'is_saved'        => false,
        ]);
    }

    // đây là function xử lý data bắt buộc phải có
    public function handleData()
    {
        $props      = $this->getProps();
        $fields     = $props['fields'];
        $limit      = $props['limit'];
        $where      = $props['where'];
        $params     = $props['params'];
        $orderby    = $props['orderby'];
        $page       = $props['paged'] ?? 1;

        $novels     = $this->novelModel->ListsFields($fields, $where, $params, $orderby, $page, $limit);
        foreach($novels['data'] as $key => $novel){
            $ratings = $this->ratingModel->ListsFields('*', 'novel_slug = ?', [$novel['slug']], "id DESC", 1, 1000);
            $countRating = count($ratings['data']) ;
            $sumRating = 0;
            foreach($ratings['data'] as $rating){
                $sumRating += $rating['rating'];
            }
            $avgRating = $countRating > 0 ? number_format($sumRating / $countRating, 1) : 0;
            $novels['data'][$key]['rating'] = $avgRating;
        }
        

        return [
            'novels' => $novels,
            'props' => $props
        ];
    }
}