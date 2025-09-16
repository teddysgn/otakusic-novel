<?php
/**
 * View file cho Schema của Restaurant
 * Dữ liệu được truyền vào view thông qua biến $schemaData
 */
?>
<script type="application/ld+json">
<?= json_encode($schemaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
</script>
