<!DOCTYPE html>
<html lang="zh">
<head>
    <?=$this->insert('layout/head')?>

    <link href="/assets/admin/css/builder.css" rel="stylesheet">

    <script>
		appvar.mode = '<?= $edit_mode ?>';
        appvar.page = <?=json_encode($page)?>
    </script>

</head>
<body>
    <?=$this->section('content')?>

    <script src="/assets/admin/js/main.js"></script>
</body>
</html>
