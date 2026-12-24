<?php
return function (array $params) {
    $ds = datastar();

    $block_id = $params['block_id'];
  print_r($params);
    $ds->replace('<input type="hidden" name="pagenum" value="2">', '[data-block-id="' . $block_id . '"] input[name="pagenum"]');
    $ds->append('dddd', '#items2');
    $ds->close();
};
