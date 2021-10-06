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


<div class="files-table">

    <table>


        <thead><tr> <th> id </th> <th> category </th> <th> fileName </th> <th> fileLabel </th> <th> fileUrl </th> <th> typeFile </th></tr></thead><tbody><?php foreach ($model as $key => $val) { ?><tr><td><?php echo $val['id']; ?> </td> 
<td><?php echo $val['category']; ?> </td> 
<td><?php echo $val['fileName']; ?> </td> 
<td><?php echo $val['fileLabel']; ?> </td> 
<td><?php echo $val['fileUrl']; ?> </td> 
<td><?php echo $val['typeFile']; ?> </td> 
</tr><?php } ?>        </tbody>
    </table>

</div>

