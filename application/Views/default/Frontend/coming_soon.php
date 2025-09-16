<?php
namespace System\Libraries;
?>
<!DOCTYPE html>
<html lang="en">

<?php
Render::block('head', ['layout' => 'default', 'title' => $title]);
?>

<body class="chapter-dropdown">
    <!-- Header -->
    <?php
    Render::block('header', ['layout' => 'default']);
    ?>
    
    <!-- Main Content -->
    <div class="mx-auto px-8 py-8">
        <?php
        Render::block(
            'comingSoon',
        );
        ?>

    </div>

    <!-- Footer -->
    <?php
    Render::block('footer', ['layout' => 'default']);
    ?>
</body>

</html>