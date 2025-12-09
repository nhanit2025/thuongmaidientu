<?php 
include('inc/myconnect.php');
include('includes/header.php');
?>
<style type="text/css">
/* ===============================
   GIAO DIỆN ADMIN THEO MÀU WEB30s
   =============================== */

body {
    background: #F8FAFC;   /* nền sáng nhẹ */
    color: #000;
    font-family: Arial, sans-serif;
}

/* ===== HEADER ===== */
.top-header {
    background: #0EA5E9 !important;  /* xanh dương Web30s */
    color: #fff;
}

/* ảnh logo hoặc text */
.top-header .title {
    font-size: 18px;
    font-weight: bold;
}

/* ===== SIDEBAR ===== */
.sidebar {
    background: #1E293B !important;  /* xanh đen Web30s */
    min-height: 100vh;
    padding-top: 10px;
}

.sidebar a {
    color: #E2E8F0;
    padding: 12px 18px;
    display: block;
    font-size: 15px;
    border-bottom: 1px solid #2D3A4D;
}

.sidebar a:hover {
    background: #0EA5E9;
    color: #fff;
}

/* ===== TITLE TRANG ===== */
.title h2 {
    color: #0EA5E9;
    text-align: center;
    font-weight: bold;
    margin-top: 20px;
    text-transform: uppercase;
}

/* ===== KHUNG CARD ===== */
.wrap-header .left {
    background: #fff;
    border-radius: 6px;
    padding: 15px;
    border: 1px solid #d9d9d9;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.title-left {
    color: #0EA5E9;
    font-size: 17px;
    font-weight: bold;
}

/* ===== BẢNG HIỂN THỊ SP ===== */
table.table {
    background: #ffffff;
    border-radius: 4px;
    overflow: hidden;
    border: 1px solid #d9d9d9;
}

table.table th {
    background: #E2E8F0;    /* xám xanh Web30s */
    color: #1E293B;
    font-weight: bold;
    text-align: center;
    border: 1px solid #cbd5e1;
}

table.table td {
    background: #ffffff;
    border: 1px solid #E2E8F0;
    padding: 10px 6px;
}

table.table tr:hover td {
    background: #F1F5F9;
}

/* ảnh sản phẩm */
table.table img {
    width: 50px;
    height: 60px;
    object-fit: cover;
    border: 1px solid #CBD5E1;
    border-radius: 4px;
}

/* ===== NÚT XEM CHI TIẾT ===== */
.link_a {
    padding: 6px 10px;
    background: #0284C7;
    border: none;
    border-radius: 4px;
    color: #fff !important;
    font-size: 14px;
}

.link_a:hover {
    background: #0369A1;
    text-decoration: none;
}

/* ===== ICON SỬA – XÓA ===== */
.action-edit {
    color: #0284C7;
}

.action-delete {
    color: red;
}

/* bảng ghi chú trạng thái */
.status-green {
    color: #16A34A !important; /* xanh lá Web30s */
    font-weight: bold;
}

.status-red {
    color: #DC2626 !important; /* đỏ */
    font-weight: bold;
}

</style>

<div class="row" style="margin-top: -15px;padding-bottom: 55px">
    <div class="col-lg-12">
        <div class="title">
            <h2>Thống kê cửa hàng</h2>
        </div>
        <div class="wrap-header">
            <div class="col-xs-12">
                <div class="left">
                    <div class="title-left">Sản phẩm bán chạy</div>
                    <hr style="margin-top: 0;border-color:#ccc">
                    <div class="content-product">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Mã sp</th>
                                    <th>Tên sp</th>
                                    <th>Hình ảnh</th>
                                    <th>Giá</th>
                                    <th>Giá bán</th>
                                    <th>Số lượng</th>
                                    <th>Lượt xem</th>
                                    <th>Số đơn hàng đặt</th>
                                    <th>Trạng thái</th>
                                    <th>Xem</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $query = "SELECT tb_order.id_product, tb_product.code_product, tb_product.name_product,tb_product.price_product,tb_product.saleprice_product, tb_product.image,tb_product.view_product,tb_product.size_product, tb_product.status_product, SUM(tb_order.quantity_product) quantity_product_order, COUNT(tb_order.id_order) total_order FROM tb_order, tb_product WHERE tb_order.id_product = tb_product.id_product GROUP BY tb_order.id_product ORDER BY quantity_product_order DESC LIMIT 10";
                                $result = mysqli_query($dbc, $query);
                                $stt = 0;
                                while ($product = mysqli_fetch_array($result, MYSQLI_ASSOC)) { 
                                    $stt++;
                                    $sl = 0;
                                    foreach (unserialize($product['size_product']) as $key => $value) {
                                       $sl += $value;
                                    }
                                ?>
                                <tr>
                                    <th><?php echo $stt; ?></th>
                                    <td><?php echo $product['code_product']; ?></td>
                                    <td><?php echo $product['name_product']; ?></td>
                                    <td><?php
                                    $img_product = explode(" ",  $product['image']);
                                    foreach ($img_product as $value) {
                                        if(isset($value) && !empty($value)){
                                          echo '<img src="../'.$value.'">';
                                          break;
                                      }
                                  }
                                  ?></td>
                                  <td><?php echo number_format($product['price_product']); ?> <strong>VND</strong></td>
                                  <td><?php echo number_format($product['saleprice_product']); ?> <strong>VND</strong></td>
                                  <td class="text-center"><?php echo $sl; ?></td>
                                  <td class="text-center"><?php echo number_format($product['view_product']); ?></td>
                                  <td class="text-center"><?php echo number_format($product['total_order']); ?></td>
                                  <td><?php echo $product['status_product'] ? "Còn hàng" : "Hết hàng"; ?></td>
                                  <td align="center"><a class="link_a" href="edit_product.php?id=<?php echo $product['id_product']; ?>"><i class="fa fa-eye"></i></a></td>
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

<?php 
include('includes/footer.php');
?>
<script type="text/javascript" src="js/thongke.js"></script>
