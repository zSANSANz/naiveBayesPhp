<?php include("utility/header.php"); ?>

    <div class="wrapper">
    <div class="container">




    <div class="row">
        <div class="col-sm-12">
            <div class="card-box table-responsive">


                <h4 class="header-title m-t-0 m-b-30">Tabel Dokumen</h4>

                <table id="datatable" class="table table-striped table-bordered">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>deskripsi dokumen</th>
                        <th>class</th>

                    </tr>
                    </thead>

                    <tbody>
                    <?php

                    include "koneksi/koneksi.php";

                    $sql = "SELECT * FROM tb_dokumen ORDER BY id_dokumen DESC";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        //output data of each row
                        while ($row = $result->fetch_assoc()) {

                            ?>

                            <tr>
                                <td><?php echo $row["id_dokumen"] ?></td>
                                <td><?php echo $row["deskripsi_dokumen"] ?></td>
                                <td><?php echo $row["class"] ?></td>
                            </tr>

                            <?php
                        }
                    }
                    else {
                        echo "0 results";
                    }

                    $conn->close();

                    ?>


                    </tbody>
                </table>
            </div>
        </div><!-- end col -->
    </div>
    <!-- end row -->



<?php include("utility/footer.php"); ?>