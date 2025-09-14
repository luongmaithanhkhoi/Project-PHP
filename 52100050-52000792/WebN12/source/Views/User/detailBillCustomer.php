<?php
    require_once("../../Controller/ProductController.php");
    require_once("../../Controller/HoaDonController.php");
    require_once("../../Controller/UserController.php");
    require_once("../../Controller/ChiTietHoaDonController.php");
    require_once("../../Controller/ProductDetailController.php");
    $id = '';
    if(isset($_GET['id'])) {
        $id = $_GET['id'];
    }
    $detailBills = (new ChiTietHoaDonController())->listOrder($id);
    $username = '';
    if(isset($_GET['username'])) {
        $username = $_GET['username'];
    }
    
?>
<section class="shoping-cart spad">
    <div class="container">
        <div class="row">
        <div class="col-lg-12">
                <div class="content-wrapper">
                    <div class="page-header">
                        <h3 class="page-title">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class="mdi mdi-home"></i>
                        </span> Quản lý hoá đơn
                        </h3>
                        <nav aria-label="breadcrumb">
                        
                        </nav>
                    </div>
        
            <div class="row">
                <div class="col-lg-12 stretch-card">
                    <div class="card">
                        <div class="card-body table-responsive">
                                <h4 class="card-title d-flex justify-content-center" >Thông tin hoá đơn</h4>
                                <table class="table table-bordered table-striped table-hover table-condensed">
                                    <thead>
                                        <tr class="table-warning" style="width: 30%">
                                            <th  class="text-center">
                                            Tên Sản Phẩm
                                            </th>
                                            <th  class="text-center">
                                            Số Lượng 
                                            </th>
                                            <th  class="text-center">
                                            Giá Bán
                                            </th>
                                            <th  class="text-center">Chức Năng</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        foreach($detailBills as  $list) {
                                            ?>
                                                <tr>
                                                    <td>
                                                    <?php
                                            
                                                        $NameProduct = (new ProductDetailController())->getMaSP($list->MaChiTietSanPham);
                                                        $Name = (new ProductController())->getNameMaSP($NameProduct->MaSP);
                                                        echo $Name->TenSpShort; 
                                                        ?>
                                                        
                                                    </td>
                                                    <td>
                                                        <?php
                                                        echo $list->SoLuongBan; 
                                                        ?>
                                                    </td>
                                                    <td>
                                                    <?php
                                                        echo $list->GiaBan; 
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <a href="../User/indexHome.php?page_layout=showBill&id=<?php echo  $username ?>">Return</a> 
                                                        <!-- <a href="../Admin/index.php?page_layout=editCustomerInfo&id=">Edits</a>  -->
                                                    </td>
                                                </tr>
                                            <?php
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
</section>