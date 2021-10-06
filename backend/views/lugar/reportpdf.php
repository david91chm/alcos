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


<div class="lugar-table">

    <table>


        <thead><tr> <th> idl </th> <th> nombre_l </th> <th> latitud </th> <th> longitud </th> <th> coords </th> <th> tipolugar_id </th> <th> lugar_id </th></tr></thead><tbody><?php foreach ($model as $key => $val) { ?><tr><td><?php echo $val['idl']; ?> </td> 
<td><?php echo $val['nombre_l']; ?> </td> 
<td><?php echo $val['latitud']; ?> </td> 
<td><?php echo $val['longitud']; ?> </td> 
<td><?php echo $val['coords']; ?> </td> 
<td><?php echo $val['tipolugar_id']; ?> </td> 
<td><?php echo $val['lugar_id']; ?> </td> 
</tr><?php } ?>        </tbody>
    </table>

</div>

