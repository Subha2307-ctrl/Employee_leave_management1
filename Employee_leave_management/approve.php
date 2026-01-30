<?php
include("config.php");
include("adminc.php");


    $sql = "select * from leave_request";
    $result = mysqli_query($conn, $sql);
    

?>
<style>
    .approve_btn{
        padding:5px 10px;
        background:green;
        color:white;
        border-radius:5px;

    }
    .reject_btn{
        padding:5px 10px;
        background:blue;
        color:white;
        border-radius:5px;

    }
</style>
<table>
    <thead>
        <tr>
        <th>Name</th>
            <th>leave_type</th>
            <th>start_date</th>
            <th>end_date</th>
            <th>reason</th>
            <th>status</th>

        </tr>
    </thead>
    <tbody>
        <?php
         if(mysqli_num_rows($result)>0){
            while($row=mysqli_fetch_assoc($result)){
                echo "
                <tr>
                <td> {$row['name']}</td>
                  <td> {$row['start_date']}</td>
                    <td> {$row['end_date']}</td>
                      <td> {$row['reason']}</td>
                        <td> {$row['leave_type']}</td>
                       <td>";
                       if($row['status']=='pending'){
                        echo "<a class='approve_btn' href='update.php?id={$row['id']}&status=approved'>Approved</a>";
                        echo "<a class='reject_btn' href='update.php?id={$row['id']}&status=rejected'>Rejected</a>";
                       }else{
                        echo "{$row['status']}";
                       }
                       
                      echo "</td> 
                 </tr> ";
            }
         }
        ?>
        
    </tbody>
   
 </table>
