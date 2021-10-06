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


<div class="clase-table">

    <table>


        <thead><tr> <th> id </th> <th> nombre </th> <th> descripcion </th> <th> clase_id </th> <th> orden </th></tr></thead><tbody><?php foreach ($model as $key => $val) { ?><tr><td><?php echo $val['id']; ?> </td> 
<td><?php echo $val['nombre']; ?> </td> 
<td><?php echo $val['descripcion']; ?> </td> 
<td><?php echo $val['clase_id']; ?> </td> 
<td><?php echo $val['orden']; ?> </td> 
</tr><?php } ?>        </tbody>
    </table>

</div>

