<?php
namespace App\Blocks\Schema;

use System\Core\BaseBlock;

class SchemaBlock extends BaseBlock {
    // Mảng chứa dữ liệu schema theo chuẩn JSON‑LD
    protected $schemaData = [];

    public function __construct() {
        $this->setLabel('Schema Block');
        $this->setName('Schema');
        $this->setProps([
            'layout'      => 'default',  // Tên file layout: default.php
        ]);
    }

    /**
     * Thiết lập toàn bộ dữ liệu schema
     *
     * @param array $data Mảng các thuộc tính schema
     * @return $this
     */
    public function setSchemaData(array $data) {
        $this->schemaData = $data;
        return $this;
    }

    /**
     * Thêm hoặc cập nhật một thuộc tính schema
     *
     * @param string $key Tên thuộc tính (ví dụ: 'name', 'address')
     * @param mixed  $value Giá trị thuộc tính
     * @return $this
     */
    public function addSchemaProperty($key, $value) {
        $this->schemaData[$key] = $value;
        return $this;
    }

    /**
     * Thêm một schema con vào thuộc tính có kiểu mảng (ví dụ: 'department')
     *
     * @param string      $key   Tên thuộc tính chứa mảng schema
     * @param SchemaBlock $child Một đối tượng SchemaBlock cần lồng vào
     * @return $this
     */
    public function addSchemaChild($key, SchemaBlock $child) {
        if (!isset($this->schemaData[$key]) || !is_array($this->schemaData[$key])) {
            $this->schemaData[$key] = [];
        }
        // Lấy dữ liệu schema con (theo mảng) và thêm vào
        $childSchemaData = $child->getSchemaData();
        $this->schemaData[$key] = $childSchemaData;
        return $this;
    }

    /**
     * Lấy dữ liệu schema dạng mảng
     *
     * @return array
     */
    public function getSchemaData() {
        return $this->schemaData;
    }

    /**
     * Hàm xử lý dữ liệu cho block.
     * Giá trị trả về sẽ được extract sang view file.
     *
     * @return array
     */
    public function handleData() {
        return ['schemaData' => $this->schemaData];
    }

    /**
     * Trả về JSON‑LD của schema (có thể dùng cho debug)
     *
     * @return string
     */
    public function toJsonLD() {
        return json_encode($this->schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }
}
