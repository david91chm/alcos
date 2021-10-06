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


<div class="cobros-table">

    <table>


        <thead><tr> <th> id </th> <th> nroCxC </th> <th> fechaReg </th> <th> fechaVto </th> <th> importeTotal </th> <th> saldoImporte </th> <th> nroAutoriz </th> <th> fechaPago </th> <th> codigoPago </th> <th> tipoTjt </th> <th> nroTjt </th> <th> codigoTransac </th> <th> orden </th> <th> user_id </th></tr></thead><tbody><?php foreach ($model as $key => $val) { ?><tr><td><?php echo $val['id']; ?> </td> 
<td><?php echo $val['nroCxC']; ?> </td> 
<td><?php echo $val['fechaReg']; ?> </td> 
<td><?php echo $val['fechaVto']; ?> </td> 
<td><?php echo $val['importeTotal']; ?> </td> 
<td><?php echo $val['saldoImporte']; ?> </td> 
<td><?php echo $val['nroAutoriz']; ?> </td> 
<td><?php echo $val['fechaPago']; ?> </td> 
<td><?php echo $val['codigoPago']; ?> </td> 
<td><?php echo $val['tipoTjt']; ?> </td> 
<td><?php echo $val['nroTjt']; ?> </td> 
<td><?php echo $val['codigoTransac']; ?> </td> 
<td><?php echo $val['orden']; ?> </td> 
<td><?php echo $val['user_id']; ?> </td> 
</tr><?php } ?>        </tbody>
    </table>

</div>

