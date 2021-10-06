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


<div class="tipolugar-table">

    <table>


        <thead><tr> <th> idtl </th> <th> tipolugar </th> <th> descrip_l </th> <th> orden </th></tr></thead><tbody><?php foreach ($model as $key => $val) { ?><tr><td><?php echo $val['idtl']; ?> </td> 
<td><?php echo $val['tipolugar']; ?> </td> 
<td><?php echo $val['descrip_l']; ?> </td> 
<td><?php echo $val['orden']; ?> </td> 
</tr><?php } ?>        </tbody>
    </table>

</div>

