<?php
    require_once("../../Controller/ProductController.php");
    require_once("../../Controller/HoaDonController.php");
    require_once("../../Controller/UserController.php");
    $numberAccounts = (new UserController())->loadInfoAccount();
    $findMKH =  (new UserController())->loadInfoAccount();
?>
<section class="shoping-cart spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="content-wrapper">
                        <div class="page-header">
                            <h3 class="page-title">
                            <span class="page-title-icon bg-gradient-primary text-white me-2 d-flex justify-content-center">
                                <i class="mdi mdi-home"></i>
                            </span> Các khách hàng
                            </h3>
                            <nav aria-label="breadcrumb">
                            <!-- <ul class="breadcrumb">
                                <li class="breadcrumb-item active" aria-current="page">
                                <span></span>Overview <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                                </li>
                            </ul> -->
                            </nav>
                        </div>
                    
                        <div class="row">
                            <div class="col-lg-12 stretch-card">
                                <div class="card">
                                    <div class="card-body table-responsive">
                                            <h4 class="card-title d-flex justify-content-center" >Thông tin khách hàng</h4>
                                            <table class="table table-bordered table-striped table-hover table-condensed">
                                                <thead>
                                                    <tr class="table-warning" style="width: 30%">
                                                        <th  class="text-center">
                                                            Username
                                                        </th>
                                                        <th  class="text-center">
                                                            Loại tài khoản
                                                        </th>
                                                        <th  class="text-center">
                                                        Trạng thái
                                                        </th>
                                                        
                                                        <th  class="text-center">Chức Năng</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                        foreach ($numberAccounts as $list) {
                                                            if($list->LoaiUser == 0) {
                                                                ?>
                                                                <tr>
                                                                    <td>
                                                                        <?php echo $list->UserName ?>
                                                                    </td>
                                                                    <td>
                                                                        <?php 
                                                                        if($list->LoaiUser== 1) {
                                                                            echo "Admin";
                                                                        } 
                                                                        if($list->LoaiUser== 0) {
                                                                            echo "Khách hàng";
                                                                        } 
                                                                        if($list->LoaiUser== 3) {
                                                                            echo "Nhân viên";
                                                                        } 
                                                                    
                                                                        ?>
                                                                    </td>
                                                                    <td>
                                                                    <?php 
                                                                        if($list->Active== 1) {
                                                                            echo "Active";
                                                                        } else {
                                                                            echo "InActive";
                                                                        }
                                                                    
                                                                        ?>
                                                                    </td>
                                                                    <td>
                                                                        <a href="../User/indexHome.php?page_layout=inforCustomer&id=<?php echo$list->UserName ?>">Details</a> |
                                                                        <a href="../User/indexHome.php?page_layout=showBill&id=<?php echo$list->UserName ?>">Show Bill</a> 
                                                                    </td>
                                                                </tr>
                                                            <?php
                                                            }
                                                            
                                                        }
                                                    ?>
                                                
                                                </tbody>
                                        </table>          
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>