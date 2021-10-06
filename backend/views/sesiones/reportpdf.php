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


<div class="sesiones-table">

    <table>


        <thead><tr> <th> id </th> <th> orden </th> <th> iduser </th> <th> horainicio </th> <th> horacierre </th></tr></thead><tbody><?php foreach ($model as $key => $val) { ?><tr><td><?php echo $val['id']; ?> </td> 
<td><?php echo $val['orden']; ?> </td> 
<td><?php echo $val['iduser']; ?> </td> 
<td><?php echo $val['horainicio']; ?> </td> 
<td><?php echo $val['horacierre']; ?> </td> 
</tr><?php } ?>        </tbody>
    </table>

</div>

