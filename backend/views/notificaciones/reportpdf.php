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


<div class="notificaciones-table">

    <table>


        <thead><tr> <th> id </th> <th> orden </th> <th> titulo </th> <th> descripcion </th> <th> imagen </th> <th> token </th> <th> keytool </th> <th> fecha </th></tr></thead><tbody><?php foreach ($model as $key => $val) { ?><tr><td><?php echo $val['id']; ?> </td> 
<td><?php echo $val['orden']; ?> </td> 
<td><?php echo $val['titulo']; ?> </td> 
<td><?php echo $val['descripcion']; ?> </td> 
<td><?php echo $val['imagen']; ?> </td> 
<td><?php echo $val['token']; ?> </td> 
<td><?php echo $val['keytool']; ?> </td> 
<td><?php echo $val['fecha']; ?> </td> 
</tr><?php } ?>        </tbody>
    </table>

</div>

