<?php

namespace App\Blocks\Rank;

use System\Core\BaseBlock;
use App\Models\PostsModel;

class RankBlock extends BaseBlock
{
    protected $novelModel;
    protected $ratingModel;
    protected $limit;
    public function __construct()
    {
        $this->novelModel = new PostsModel('novel');
        $this->ratingModel = new PostsModel('rating');
        $this->setLabel('Rank Block'); //Bat buoc: Khai bao ten cua Block
        $this->setName('Rank'); //Bat buoc: Khai bao ten Folder Block
        //Bat buoc: Khai bao cac Props mac dinh cua Block
        $this->setProps([
            'layout'        => 'default',
        ]);
        $this->limit = option('default_limit') ?? 10;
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