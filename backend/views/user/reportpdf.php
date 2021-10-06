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


<div class="user-table">

    <table>


        <thead><tr> <th> id </th> <th> username </th> <th> auth_key </th> <th> password_hash </th> <th> password_reset_token </th> <th> email </th> <th> status </th> <th> created_at </th> <th> updated_at </th> <th> nombre </th> <th> apellido </th> <th> orden </th></tr></thead><tbody><?php foreach ($model as $key => $val) { ?><tr><td><?php echo $val['id']; ?> </td> 
<td><?php echo $val['username']; ?> </td> 
<td><?php echo $val['auth_key']; ?> </td> 
<td><?php echo $val['password_hash']; ?> </td> 
<td><?php echo $val['password_reset_token']; ?> </td> 
<td><?php echo $val['email']; ?> </td> 
<td><?php echo $val['status']; ?> </td> 
<td><?php echo $val['created_at']; ?> </td> 
<td><?php echo $val['updated_at']; ?> </td> 
<td><?php echo $val['nombre']; ?> </td> 
<td><?php echo $val['apellido']; ?> </td> 
<td><?php echo $val['orden']; ?> </td> 
</tr><?php } ?>        </tbody>
    </table>

</div>

