<style>
    #sortable { list-style-type: none; margin: 0; padding: 0; width: 100%; }
    #sortable li { margin: 3px 3px 3px 0; padding: 1px; float: left; width: 80px; height: 80px; font-size: 12px; text-align: center; }
    .ui-state-default{
        cursor: move;
        overflow: hidden
    }
</style>

<ul id="sortable">
    <?php    $i = 0;
    foreach ($model as $key => $val) {
    ?>      
    <li class="ui-state-default" id="<?php echo $val->id; ?>"> 
        <i class="text-danger">#<?php echo $val->orden; ?></i> 
        <p style="font-size: 10px"><?php echo $val->id; ?></p>  
    </li>
    <?php    $i++;
    }
    ?></ul>

