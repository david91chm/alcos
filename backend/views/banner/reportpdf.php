<style>
    table tbody tr td{
        border:1px solid #000 ;
        padding: 5px;
        font-size: 12px

    }
    table  thead  tr  th{
        border: 1px solid #000;
        background-color: #000;
        color: #FFF;
        padding: 5px
    }
</style>


<div class="banner-table">

    <table>


        <thead><tr> <th> id </th> <th> plugin_id </th> <th> titulo </th> <th> imagen_path </th> <th> descripcion </th> <th> enlace </th> <th> promocionId </th> <th> orden </th></tr></thead><tbody><?php foreach ($model as $key => $val) { ?><tr><td><?php echo $val['id']; ?> </td> 
<td><?php echo $val['plugin_id']; ?> </td> 
<td><?php echo $val['titulo']; ?> </td> 
<td><?php echo $val['imagen_path']; ?> </td> 
<td><?php echo $val['descripcion']; ?> </td> 
<td><?php echo $val['enlace']; ?> </td> 
<td><?php echo $val['promocionId']; ?> </td> 
<td><?php echo $val['orden']; ?> </td> 
</tr><?php } ?>        </tbody>
    </table>

</div>

