<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <h1 class="text-center mx-auto">fectch data from user</h1>
    <div class="container">
        <div class="row">
            <div class="col-8">
                <table class="table table-bordered table-hover table-striped">

                    <tr>
                        <th>id</th>
                        <th>name</th>
                        <th>email</th>
                        <th>password</th>
                        <th>city</th>
                        <th>gender</th>

                    </tr>
                    <?php
                    include "connection.php";
                        $fetch_data = mysqli_query($connection , "SELECT * FROM STUDENT");

                        foreach($fetch_data as $value){
                            ?>

                            <tr>
                                <td><?php echo $value['id'];?></td>
                                <td><?php echo $value['name'];?></td>
                                <td><?php echo $value['email'];?></td>
                                <td><?php echo $value['password'];?></td>
                                <td><?php echo $value['city'];?></td>
                                <td><?php echo $value['gender'];?></td>
                            </tr>

                    <?php
                        }
                    ?>


                </table>

            </div>
        </div>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>