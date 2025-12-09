<?php include('inc/myconnect.php'); ?>
<style>
  .thongbao{
    background: #d54e21;
    width: 20px;
    height: 20px;
    text-align: center;
    color: white;
    display: inline-block;
    border-radius: 50%;
    font-size: 11px;
    line-height: 20px;
  }
</style>
<div class="collapse navbar-collapse navbar-ex1-collapse wrap-sidebar">
    <ul class="nav navbar-nav side-nav">
        <li style="background:#1b926c;color:#fff;">
          <a href="index.php" style="color:#fff;"><img src="../image/logo-top.png" width="100%"></a>
        </li>
        <li style="color:rgba(26,27,23,0.87);" class="li-first">
            <a href="index.php"><i class="fa fa-fw fa-user"></i> 
               <?php
               $uid = $_SESSION['uid'];
               $query_name = "SELECT name_user FROM tb_user where id_user={$uid}";
               $result_name = mysqli_query($dbc, $query_name);
               list($name_user) = mysqli_fetch_array($result_name, MYSQLI_NUM);
               echo $name_user;
               ?>
               <div style=" padding-left: 15px;font-size: 12px">
                 <i class="fa fa-fw fa-circle" style="color: #5cb85c; font-size: 10px;"></i> online
             </div>
         </a>
     </li>

     <li class="li-first">
        <a href="index.php" style="color:#fff;"><i class="fa fa-fw fa-home"></i> Trang chủ</a>
    </li>
     <li>
            <a href="list_user.php">
                <i class="fa fa-users"></i> Quản lý khách hàng
            </a>
        </li>

    <li class="li-first danh-muc">
        <a href="javascript:;" data-toggle="collapse" data-target="#menu"><i class="fa fa-fw fa-tags icon"></i>
            <span class="text">Danh mục</span> <i class="fa fa-fw fa-angle-double-down"></i>
        </a>
        <ul id="menu" class="collapse">
            <li class="loaisanpham">
                <a href="list_category.php"><i class="fa fa-fw fa-list"></i> Loại sản phẩm</a>
            </li>
            
            <li class="sanpham">
                <a href="list_product.php"><i class="fa fa-fw fa-list"></i> Sản phẩm</a>
            </li>
        </ul>
    </li>
    

         
    <li class="li-first kinh-doanh">
        <a href="javascript:;" data-toggle="collapse" data-target="#sales"><i class="fa fa-fw fa-line-chart"></i>
           Quản lý đơn hàng<i class="fa fa-fw fa-angle-double-down"></i>
            <?php if ( !empty($sodon_dathang) && $sodon_dathang > 0 ){
                ?>
                <span class="thongbao"><?php echo $sodon_dathang+$sodon_hoadon;  ?></span>
                <?php
              }
            ?>
        </a>
        <ul id="sales" class="collapse">
          
           <li class="themdonhang">
               <a href="add_order.php"><i class="fa fa-fw fa-plus"></i> Thêm mới</a>
           </li>
            <li class="dathang">
                <a href="list_order.php"><i class="fa fa-fw fa-list"></i> Đặt hàng
                <?php if ( !empty($sodon_dathang) && $sodon_dathang > 0 ){
                    ?>
                    <span class="thongbao"><?php echo $sodon_dathang;  ?></span>
                    <?php
                  }
                ?>
                </a>
            </li>
            
        </ul>
    </li>
      
<li class="li-first lien-he">
    <a href="javascript:;" data-toggle="collapse" data-target="#customer"><i class="fa fa-fw fa-male"></i> Liên hệ
        <i class="fa fa-fw fa-angle-double-down"></i></a>
        <ul id="customer" class="collapse">
            <li class="thongtin">
                <a href="list_contact.php"><i class="fa fa-fw fa-info-circle"></i> Thông tin</a>
            </li>
<!--             <li>
                <a href="list_product.php"><i class="fa fa-fw fa-list"></i> Tích lũy</a>
            </li> -->
        </ul>
    </li>
    <?php 
    if ( $_SESSION['type_user'] == 0 ) {

     ?>
     <li class="tai-khoan">
        <a href="javascript:;" data-toggle="collapse" data-target="#demo_user"><i class="fa fa-fw fa-users"></i> Tài khoản
            <i class="fa fa-fw fa-angle-double-down"></i>
        </a>
        <ul id="demo_user" class="collapse">
            <li class="nguoidung">
                <a href="list_user.php"><i class="fa fa-fw fa-list"></i> Danh sách</a>
            </li>
        </ul>
    </li>
    <?php
}
?>

</ul>

</div>
<!-- /.navbar-collapse -->
</nav>
<div id="page-wrapper">

    <div class="container-fluid">

      