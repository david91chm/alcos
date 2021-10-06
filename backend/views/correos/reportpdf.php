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


<div class="correos-table">

    <table>


        <thead><tr> <th> id </th> <th> emisor </th> <th> receptor </th> <th> contenido </th> <th> orden </th> <th> fecha </th> <th> idemisor </th></tr></thead><tbody><?php foreach ($model as $key => $val) { ?><tr><td><?php echo $val['id']; ?> </td> 
<td><?php echo $val['emisor']; ?> </td> 
<td><?php echo $val['receptor']; ?> </td> 
<td><?php echo $val['contenido']; ?> </td> 
<td><?php echo $val['orden']; ?> </td> 
<td><?php echo $val['fecha']; ?> </td> 
<td><?php echo $val['idemisor']; ?> </td> 
</tr><?php } ?>        </tbody>
    </table>

</div>

