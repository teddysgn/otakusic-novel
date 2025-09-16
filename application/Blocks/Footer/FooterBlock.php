<?php
namespace App\Blocks\Footer;

use System\Core\BaseBlock;
use App\Models\TermsModel;

class FooterBlock extends BaseBlock {
   
    protected $termModel;
    public function __construct() {
        $this->setLabel('Footer Block');
        $this->setName('Footer');
        $this->termModel = new TermsModel();
        $this->setProps([
            'layout'      => 'default', 
        ]);
    }

    // đây là function xử lý data bắt buộc phải có
    public function handleData(){
        $categories = $this->termModel->getTerms('*');

        usort($categories, function ($a, $b) {
            return strcmp($a['slug'], $b['slug']);  // So sánh chuỗi 'name'
        });
        return [
            'categories' => $categories,
            'props' => $this->getProps(),
        ];
    }
}
