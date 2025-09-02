<?php include("utility/header.php"); ?>
<?php include("controller/dataMiningSatu.php"); ?>

    <div class="wrapper">
    <div class="container">


    <div class="row">
        <div class="col-sm-12">
            <div class="card-box table-responsive">

                <h4 class="header-title m-t-0 m-b-30">Dokumen Sebelum dilakukan perhitungan</h4>
                <table id="datatable" class="table table-striped table-bordered">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>deskripsi dokumen</th>
                        <th>munafik</th>
                        <th>dukung</th>
                        <th>maju</th>
                        <th>jelek</th>
                        <th>kecewa</th>
                        <th>class</th>

                    </tr>
                    </thead>

                    <tbody>
                    <?php

                    //include "koneksi/koneksi.php";

                    $sql = "SELECT * FROM tb_dokumen ORDER BY id_dokumen DESC";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        //output data of each row
                        while ($row = $result->fetch_assoc()) {

                            ?>

                            <tr>
                                <td><?php echo $row["id_dokumen"] ?></td>
                                <td><?php echo $row["deskripsi_dokumen"] ?></td>
                                <td><?php echo $row["munafik"] ?></td>
                                <td><?php echo $row["dukung"] ?></td>
                                <td><?php echo $row["maju"] ?></td>
                                <td><?php echo $row["jelek"] ?></td>
                                <td><?php echo $row["kecewa"] ?></td>
                                <td><?php

                                    if ($row["class"] == 1) {
                                        echo "positif";
                                    }
                                    else if ($row["class"] == -1) {
                                        echo "negatif";
                                    }
                                    else {
                                        echo "unknown";
                                    }

                                    ?></td>
                            </tr>

                            <?php

                            $sqlInsertHasil = "INSERT INTO tb_dokumen_hasil VALUES(" . $row["id_dokumen"] . ",'" . $row["deskripsi_dokumen"] . "'," . $row["munafik"] . "," . $row["dukung"] . "," . $row["maju"] . "," . $row["jelek"] . "," . $row["kecewa"] . "," . $row["class"] . ")";
                            //echo $sqlInsertHasil . "<br/>";

                            $conn->query($sqlInsertHasil);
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


    <!-- Row start -->
    <div class="row">
        <div class="col-md-12">
            <div class="card-box">


                <h1>1.Hitung probabilitas bersyarat (likehood)</h1>
                <p class="text-muted">

                    <?php

                    include "koneksi/koneksi.php";

                    $kata = ["munafik", "dukung", "maju", "jelek", "kecewa"];

                    echo "1a. menghitung likehood positif <br/>";
                    for ($i = 0; $i <= 4; $i++) {
                        $sqlSumNegatif = "SELECT SUM(" . $kata[$i] . ") AS total_negatif FROM tb_dokumen WHERE class=-1";
                        //echo $sqlSumNegatif."<br /><br /><br />";
                        $resultSumNegatif = $conn->query($sqlSumNegatif);
                        while ($rowSumNegatif = $resultSumNegatif->fetch_assoc()) {
                            $totalNegatif[0] = $rowSumNegatif["total_negatif"];

                            $sqlCountNegatif = "SELECT COUNT(id_dokumen) as count_negatif FROM tb_dokumen WHERE class=-1";
                            $resultCountNegatif = $conn->query($sqlCountNegatif);

                            while ($rowCountNegatif = $resultCountNegatif->fetch_assoc()) {
                                $CountNegatif[0] = $rowCountNegatif["count_negatif"];
                                $probabilitasNegatif = $CountNegatif[0];
                                $class_negatif = $totalNegatif[0] / $CountNegatif[0];

                                if ($hasil_perkalian_class_negatif == 0) {
                                    $hasil_perkalian_class_negatif = $class_negatif;
                                }
                                else {
                                    $hasil_perkalian_class_negatif = $hasil_perkalian_class_negatif * $class_negatif;
                                }


                                echo " (" . $totalNegatif[0] . " / " . $CountNegatif[0] . ") " . " = " . $hasil_perkalian_class_negatif . " <br/> X ";


                            }
                        }
                    }

                    ?>

                    <?php
                    echo " 1a.negatif = " . $hasil_perkalian_class_negatif . "<br/>";
                    echo "<br /> ";
                    echo "1b. menghitung likehood negatif <br/>";

                    for ($j = 0; $j <= 4; $j++) {
                        $sqlSumPositif = "SELECT SUM(" . $kata[$j] . ") AS total_positif FROM tb_dokumen WHERE class=1";
                        //echo $sqlSumPositif."<br /><br /><br />";
                        $resultSumPositif = $conn->query($sqlSumPositif);
                        while ($rowSumPositif = $resultSumPositif->fetch_assoc()) {
                            $totalPositif[0] = $rowSumPositif["total_positif"];

                            $sqlCountPositif = "SELECT COUNT(id_dokumen) as count_positif FROM tb_dokumen WHERE class=1";
                            $resultCountPositif = $conn->query($sqlCountPositif);


                            while ($rowCountPositif = $resultCountPositif->fetch_assoc()) {
                                $CountPositif[0] = $rowCountPositif["count_positif"];
                                $probabilitasPositif = $CountPositif[0];
                                $class_positif = $totalPositif[0] / $CountPositif[0];

                                if ($hasil_perkalian_class_positif == 0) {
                                    $hasil_perkalian_class_positif = $class_positif;
                                }
                                else {
                                    $hasil_perkalian_class_positif = $hasil_perkalian_class_positif * $class_positif;
                                }
                                ?>


                                <?php
                                echo " (" . $totalPositif[0] . " / " . $CountPositif[0] . ") " . " = " . $hasil_perkalian_class_positif . " <br/> X";
                                ?>


                                <?php


                            }
                        }
                    }


                    echo " 1b.positif = " . $hasil_perkalian_class_positif . "<br/>";

                    ?>

                <div class="clearfix"></div>


            </div>
        </div>

    </div>
    <!-- End of Row -->

    <!-- Row start -->
    <div class="row">
        <div class="col-md-12">
            <div class="card-box">


                <h1><?php echo " 2. Hitung probabilitas prior dari class negatif dan positif  <br /> "; ?></h1>
                <p class="text-muted">


                    <?php

                    echo " " . $probabilitasNegatif . "/" . "(" . $probabilitasNegatif . " + " . $probabilitasPositif . ") = ";
                    echo " " . $probabilitasNegatif / ($probabilitasNegatif + $probabilitasPositif) . "<br/>";
                    echo " " . $probabilitasPositif . "/" . "(" . $probabilitasNegatif . " + " . $probabilitasPositif . ") = ";
                    echo " " . $probabilitasPositif / ($probabilitasNegatif + $probabilitasPositif) . "<br/>";


                    ?>

                <div class="clearfix"></div>


            </div>
        </div>

    </div>
    <!-- End of Row -->


    <!-- Row start -->
    <div class="row">
        <div class="col-md-12">
            <div class="card-box">


                <h1>3. Hitung probabilitas posterior dengan memasukkan rumus bayes</h1>
                <p class="text-muted">
                    3.a probabilitas posterior untuk positif<br/>
                    <?php

                    echo " " . $hasil_perkalian_class_negatif . " X " . $probabilitasNegatif / ($probabilitasNegatif + $probabilitasPositif) . " / " . ($probabilitasNegatif + $probabilitasPositif) . " = ";
                    echo " " . ($hasil_perkalian_class_negatif * ($probabilitasNegatif / ($probabilitasNegatif + $probabilitasPositif))) / ($probabilitasNegatif + $probabilitasPositif);


                    ?>
                    <br/>
                    <br/>
                    3.b probabilitas posterior untuk negatif<br/>
                    <?php

                    echo " " . $hasil_perkalian_class_positif . " X " . $probabilitasPositif / ($probabilitasNegatif + $probabilitasPositif) . " / " . ($probabilitasNegatif + $probabilitasPositif) . " = ";
                    echo " " . ($hasil_perkalian_class_positif * ($probabilitasPositif / ($probabilitasNegatif + $probabilitasPositif))) / ($probabilitasNegatif + $probabilitasPositif);


                    ?>

                </p>

                <div class="clearfix"></div>


            </div>
        </div>

    </div>
    <!-- End of Row -->


    <?php

    //include "koneksi/koneksi.php";

    $sql = "SELECT * FROM tb_dokumen ORDER BY id_dokumen DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        //output data of each row
        while ($row = $result->fetch_assoc()) {

            ?>

            <?php
            if ($row["class"] == 0) {
                if (($hasil_perkalian_class_negatif * ($probabilitasNegatif / ($probabilitasNegatif + $probabilitasPositif))) / ($probabilitasNegatif + $probabilitasPositif) > ($hasil_perkalian_class_positif * ($probabilitasPositif / ($probabilitasNegatif + $probabilitasPositif))) / ($probabilitasNegatif + $probabilitasPositif)) {
                    $sqlUpdateHasil = "UPDATE tb_dokumen SET class = 1 WHERE id_dokumen = " . $row["id_dokumen"];

                    $conn->query($sqlUpdateHasil);


                }
                else {
                    echo "negatif";
                }
                echo "";
            }

            ?>
            <?php


        }
    }
    else {
        echo "0 results";
    }


    ?>


    <div class="row">
        <div class="col-sm-12">
            <div class="card-box table-responsive">

                <h4 class="header-title m-t-0 m-b-30">Dokumen Setelah dilakukan perhitungan</h4>

                <table id="datatable-fixed-header" class="table table-striped table-bordered">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>deskripsi dokumen</th>
                        <th>munafik</th>
                        <th>dukung</th>
                        <th>maju</th>
                        <th>jelek</th>
                        <th>kecewa</th>
                        <th>class</th>

                    </tr>
                    </thead>

                    <tbody>
                    <?php

                    //include "koneksi/koneksi.php";

                    $sql = "SELECT * FROM tb_dokumen ORDER BY id_dokumen DESC";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        //output data of each row
                        while ($row = $result->fetch_assoc()) {

                            ?>

                            <tr>
                                <td><?php echo $row["id_dokumen"] ?></td>
                                <td><?php echo $row["deskripsi_dokumen"] ?></td>
                                <td><?php echo $row["munafik"] ?></td>
                                <td><?php echo $row["dukung"] ?></td>
                                <td><?php echo $row["maju"] ?></td>
                                <td><?php echo $row["jelek"] ?></td>
                                <td><?php echo $row["kecewa"] ?></td>
                                <td><?php

                                    if ($row["class"] == 1) {
                                        echo "positif";
                                    }
                                    else if ($row["class"] == -1) {
                                        echo "negatif";
                                    }
                                    else {
                                        echo "unknown";
                                    }

                                    ?></td>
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