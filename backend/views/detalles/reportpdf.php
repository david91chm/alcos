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


<div class="detalles-table">

    <table>


        <thead><tr> <th> id </th> <th> codigo </th> <th> nombre </th> <th> nombreWeb </th> <th> claseId </th> <th> docPdf </th> <th> precio </th> <th> estado </th> <th> puntos </th> <th> cantidad </th> <th> lineaId </th> <th> bitbolId </th> <th> productosId </th> <th> promocionId </th></tr></thead><tbody><?php foreach ($model as $key => $val) { ?><tr><td><?php echo $val['id']; ?> </td> 
<td><?php echo $val['codigo']; ?> </td> 
<td><?php echo $val['nombre']; ?> </td> 
<td><?php echo $val['nombreWeb']; ?> </td> 
<td><?php echo $val['claseId']; ?> </td> 
<td><?php echo $val['docPdf']; ?> </td> 
<td><?php echo $val['precio']; ?> </td> 
<td><?php echo $val['estado']; ?> </td> 
<td><?php echo $val['puntos']; ?> </td> 
<td><?php echo $val['cantidad']; ?> </td> 
<td><?php echo $val['lineaId']; ?> </td> 
<td><?php echo $val['bitbolId']; ?> </td> 
<td><?php echo $val['productosId']; ?> </td> 
<td><?php echo $val['promocionId']; ?> </td> 
</tr><?php } ?>        </tbody>
    </table>

</div>

