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


<div class="procesos-table">

    <table>


        <thead><tr> <th> id </th> <th> proceso_id </th> <th> route </th> <th> descripcion </th> <th> mostrar </th></tr></thead><tbody><?php foreach ($model as $key => $val) { ?><tr><td><?php echo $val['id']; ?> </td> 
<td><?php echo $val['proceso_id']; ?> </td> 
<td><?php echo $val['route']; ?> </td> 
<td><?php echo $val['descripcion']; ?> </td> 
<td><?php echo $val['mostrar']; ?> </td> 
</tr><?php } ?>        </tbody>
    </table>

</div>

