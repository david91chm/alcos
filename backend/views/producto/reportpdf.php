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


<div class="producto-table">

    <table>


        <thead><tr> <th> id </th> <th> codigo </th> <th> nombre </th> <th> receta </th> <th> clase_id </th> <th> subclase_id </th> <th> orden </th> <th> muestra </th></tr></thead><tbody><?php foreach ($model as $key => $val) { ?><tr><td><?php echo $val['id']; ?> </td>
<td><?php echo $val['codigo']; ?> </td>
<td><?php echo $val['nombre']; ?> </td>
<td><?php echo $val['receta']; ?> </td>
<td><?php echo $val['nuevo']; ?> </td> 
<td><?php echo $val['clase_id']; ?> </td>
<td><?php echo $val['subclase_id']; ?> </td>
<td><?php echo $val['orden']; ?> </td>
<td><?php echo $val['muestra']; ?> </td>
</tr><?php } ?>        </tbody>
    </table>

</div>
