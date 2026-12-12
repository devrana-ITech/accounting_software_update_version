<?php 
require_once('./../../config.php');

if(isset($_GET['id'])){
    $sql = $conn->query("SELECT * FROM `voucher_entries` where id =" .$_GET['id']);
    foreach($sql->fetch_array() as $k => $v){
        $meta[$k] = $v;
    }
}


$val = $_settings->userdata('year_id');
$qry_year = $conn->query("SELECT max(voucher_number) as vn FROM `voucher_entries` where year_id = '$val' and journal_type = 'dv'");
if($qry_year->num_rows > 0){
        $res1 = $qry_year->fetch_array();
        foreach($res1 as $k1 => $v1){
            $$k1 = $v1;
		$v1 = $v1 + 1;
        }
    }


$v_num = $conn->query("SELECT max(voucher_number) as vn FROM `voucher_entries` where year_id = '$val' and journal_type = 'jv'");
if($v_num->num_rows > 0){
        $res1 = $v_num->fetch_array();
        foreach($res1 as $key1 => $value1){
            $$key1 = $value1;
		$value1 = $value1 + 1;
        }
    }

  
           

?>

<style>
	select {
      background: #f0dcf7;
	  width: 100%;
}
.table th, .table td {
	padding: 5px;
}

tr
{
  line-height: 20px;
}
.select2-results {  background: #f0dcf7; }
.select2-search input { background: #f0dcf7; }
.select2-selection__rendered { background: #f0dcf7; }
.select2-search { background: #f0dcf7; }
.select2-results__option--highlighted { background: #f0dcf7; }
.select2-results__option[aria-selected=true] { background: #f0dcf7; }


.select2-container .select2-selection--single{
	padding: 0px;
	margin-top: 4px;
	height:34px !important;
	width: 100% !important;
}

.select2-container--default .select2-selection--single{
	padding: 0px;
	border: 1px solid blue !important; 
	border-radius: 0px !important;
}
</style>
<div class="container-fluid">
    <form action="" id="manage-entry">
        <input type="hidden" name="id" value="<?= isset($meta['id']) ? $meta['id'] : '' ?>">
        <input type="hidden" name="journal_type" value="dv">
		<input type="hidden" name="new" id="new" value="0">
        <!-- <input type="hidden" name="account_id[]" value="1"> -->
        <input type="hidden" name="group_id[]" >
        <input type="hidden" name="amount[]" >
    
        <div class="row">
        <div class="col-md-2 form-group">
                Entry Date<input style="background-color: #f0dcf7;" type="date" id="journal_date" name="journal_date" class="form-control form-control-sm form-control-border rounded-0" value="<?= isset($meta['journal_date'])  ? $meta['journal_date'] : date("Y-m-d") ?>" required>
            </div>

            <div class="col-md-2 form-group">
                Voucher Number<input style="background-color: #f0dcf7;" type="text" id="voucher_number" name="voucher_number" class="form-control form-control-sm form-control-border rounded-0" value="<?=  isset($meta['voucher_number'])  ? $meta['voucher_number'] : "" ?>" required>
            </div>
			<div class="col-md-4 form-group">
                Narration of Transaction<input style="background-color: #f0dcf7;" type="text" id="description" name="description" class="form-control form-control-sm rounded-0" value="<?=  isset($meta['description'])  ? $meta['description'] : "" ?>" required>
				
            </div>

            <div class="col-md-2 form-group">
				Source of Fund<br>
				<select id="source_fund" name="source_fund" class="from-control form-control-sm select2" required>
                    <option value="" disabled selected></option>
					<option value="wb" <?= (isset($meta['source_fund']) && $meta['source_fund'] == 'wb') ? 'selected' : '' ?>>World Bank</option>
					<option value="gob" <?= (isset($meta['source_fund']) && $meta['source_fund'] == 'gob') ? 'selected' : '' ?>>GoB</option>
                </select>
            </div>
			
			
			<div class="col-md-2 form-group">
                Fund Type<br><select id="dli_type" name="dli_type" class="from-control form-control-sm select2" required>
                    <option value="" disabled selected></option>
					<option value="DLI" <?= (isset($meta['dli_type']) && $meta['dli_type'] == 'DLI') ? 'selected' : '' ?>>DLI</option>
					<option value="Non-DLI" <?= (isset($meta['dli_type']) && $meta['dli_type'] == 'Non-DLI') ? 'selected' : '' ?>>Non-DLI</option>
                </select>
            </div>

            </div>
		<div class="row">

            <div class="col-md-6 form-group">
                Component No<br><select id="component_number" name="component_number" class="from-control form-control-sm select2" data-width="auto" required>				
                    <option value="" disabled selected></option>
                    <?php 
                    $components = $conn->query("SELECT * FROM `tbl_component`");
                    while($comp = $components->fetch_assoc()):
                    ?>
                    <option value="<?= $comp['id'] ?>" <?= isset($meta['component_number']) && $meta['component_number'] == $comp['id'] ? "selected" : "" ?>><?= $comp['com_name'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
			<div class="col-md-6 form-group">
                Category No<br><select id="category_number" name="category_number" class="from-control form-control-sm select2" data-width="auto" required>
                    <option value="" disabled selected></option>
                    <?php 
                    $components = $conn->query("SELECT * FROM `tbl_category`");
                    while($comp = $components->fetch_assoc()):
                    ?>
                    <option value="<?= $comp['id'] ?>" <?= isset($meta['category_number']) && $meta['category_number'] == $comp['cat_id'] ? "selected" : "" ?>><?= $comp['cat_id'].'. '.$comp['cat_name'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
		</div>

        <div class="row">
			<div class="col-md-4 form-group">
                Payee Name<select id="payee_name" name="payee_name" class="from-control form-control-sm select2" data-width="auto" required>
                    <option value="" disabled selected></option>
                    <?php 
                    $accounts = $conn->query("SELECT * FROM `payee` order by `payee_name` asc ");
                    while($row = $accounts->fetch_assoc()):
                    ?>
                    <option value="<?= $row['id'] ?>" <?= isset($meta['payee_name']) && $meta['payee_name'] == $row['id'] ? "selected" : "" ?>><?= $row['payee_name'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
			
			<div class="col-md-2 form-group">
                Net Amount<input style="background-color: #f0dcf7;" type="number" id="net_amt" name="net_amt" class="form-control form-control-sm rounded-0" value="<?=  isset($meta['net_amt'])  ? $meta['net_amt'] : "0" ?>" onkeyup="net_pay()" required>
            </div>
			
			<div class="col-md-2 form-group">
                VAT Deduction<input style="background-color: #f0dcf7;" type="number" id="vat_deduction" name="vat_deduction" class="form-control form-control-sm rounded-0" value="<?=  isset($meta['vat_deduction'])  ? $meta['vat_deduction'] : "0" ?>" onkeyup="net_pay()" required>
            </div>
			<div class="col-md-2 form-group">
                IT Deduction<input style="background-color: #f0dcf7;" type="number" id="it_deduction" name="it_deduction" class="form-control form-control-sm rounded-0" value="<?=  isset($meta['it_deduction'])  ? $meta['it_deduction'] : "0" ?>" onkeyup="net_pay()" required>
            </div>
        </div>


        <div class="row">
			<div class="col-md-2 form-group">
                SC Deduction<input style="background-color: #f0dcf7;" type="number" id="sc_deduction" name="sc_deduction" class="form-control form-control-sm rounded-0" value="<?=  isset($meta['sc_deduction'])  ? $meta['sc_deduction'] : "0" ?>" onkeyup="net_pay()" required>
            </div>
			
			<div class="col-md-1 form-group">
                SD Deduction<input style="background-color: #f0dcf7;" type="number" id="security_deduction" name="security_deduction" class="form-control form-control-sm rounded-0" value="<?=  isset($meta['security_deduction'])  ? $meta['security_deduction'] : "0" ?>" onkeyup="net_pay()" required>
            </div>
			<div class="col-md-1 form-group">
                Commission<input style="background-color: #f0dcf7;" type="number" id="comm_deduction" name="comm_deduction" class="form-control form-control-sm rounded-0" value="<?=  isset($meta['comm_deduction'])  ? $meta['comm_deduction'] : "0" ?>" onkeyup="net_pay()" required>
            </div>
			
			<div class="col-md-1 form-group">
                Advice No.<input style="background-color: #f0dcf7;" type="text" id="chq_number" name="chq_number" class="form-control form-control-sm rounded-0" value="<?=  isset($meta['chq_number'])  ? $meta['chq_number'] : "" ?>" required>
            </div>
			<div class="col-md-1 form-group">
                Advice VAT/Tax<input style="background-color: #f0dcf7;" type="text" id="chq_number_tax" name="chq_number_tax" class="form-control form-control-sm rounded-0" value="<?=  isset($meta['chq_number_tax'])  ? $meta['chq_number_tax'] : "" ?>" required>
            </div>
			<div class="col-md-2 form-group">
                Package No.<select id="pkg_number" name="pkg_number" class="from-control form-control-sm select2" data-width="auto">
                    <option value="" disabled selected></option>
                    <?php 
                    $accounts = $conn->query("SELECT * FROM `pkg` order by `pack_name` asc ");
                    while($row = $accounts->fetch_assoc()):
                    ?>
                    <option value="<?= $row['id'] ?>" <?= isset($meta['pkg_number']) && $meta['pkg_number'] == $row['id'] ? "selected" : "" ?>><?= $row['pack_name'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
			<div class="col-md-2 form-group">
				Expenditure Type<br>
				<select id="exp_type" name="exp_type" class="from-control form-control-sm select2" data-width="auto" required>
					<<option value="" disabled selected></option>
                    <option value="1" <?= isset($meta['exp_type']) && $meta['exp_type'] == 1 ? "selected" : "" ?>>Prior Review</option>
					<option value="2" <?= isset($meta['exp_type']) && $meta['exp_type'] == 2 ? "selected" : "" ?>>Post Review</option>
                </select>
            </div>
			<div class="col-md-2 form-group">
                Expenditure Group<select id="exp_group" name="exp_group" class="from-control form-control-sm select2" data-width="auto" required>
                    <option value="" disabled selected></option>
                    <?php 
                    $accounts = $conn->query("SELECT * FROM `exp_group`");
                    while($row = $accounts->fetch_assoc()):
                    ?>
                    <option value="<?= $row['id'] ?>" <?= isset($meta['exp_group']) && $meta['exp_group'] == $row['id'] ? "selected" : "" ?>><?= $row['exp_name'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>






       <div class="row">
            <div class="form-group col-md-5">Account-Economic Code (Dr)<select id="account_id" name="account_id[]" class="from-control form-control-sm select2" required>>
                    <option value="" disabled selected></option>
                    <?php 
                    $accounts = $conn->query("SELECT * FROM `account_list` where delete_flag = 0 and `status` = 1 order by `acc_code` asc ");
                    while($row = $accounts->fetch_assoc()):
                        unset($row['description']);
                        $account_arr[$row['id']] = $row;
                         $selected = (
                            isset($meta['account_id']) &&
                            $meta['account_id'] == $row['id']
                        ) ? 'selected' : '';
                    ?>
                    <option value="<?= $row['id'] ?>" <?= $selected ?>> <?= htmlspecialchars($row['acc_code'] . ' - ' . $row['name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>





            

            <div class="form-group col-md-2">Bank/Cash (Cr)<select id="gr_id" name="gr_id" class="from-control form-control-sm select2" required>
                    <option value="" disabled selected></option>
                    <?php 
                    $groups = $conn->query("SELECT * FROM `account_list` where id >= 51 and id <= 52 order by `name` asc ");
                    while($row = $groups->fetch_assoc()):
                        unset($row['description']);
                        $group_arr[$row['id']] = $row;
                         $selected = (
                            isset($meta['gr_id']) &&
                            $meta['gr_id'] == $row['id']
                        ) ? 'selected' : '';
                    ?>
                    <option value="<?= $row['id'] ?>"<?= $selected ?>><?= htmlspecialchars($row['name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            

            <div class="col-md-2 form-group">
                Gross Amount<input style="background-color: #f0dcf7;" type="number" id="gross_amt" name="gross_amt" class="form-control form-control-sm rounded-0" value="<?= isset($meta['gross_amt'])  ? $meta['gross_amt'] : "0" ?>" onkeyup="net_pay()" required>
            </div>

            <div class="col-md-2 form-group">
                Dollar<input style="background-color: #f0dcf7;" type="number" id="dollar" name="dollar" class="form-control form-control-sm rounded-0" value="<?= isset($meta['dollar'])  ? $meta['dollar'] : "0" ?>"  required>
            </div>
            </div>
            <div class="col-md-12 form-group">
                Comment <textarea style="background-color: #f0dcf7;" type="text" id="comment" name="comment" class="form-control form-control-sm rounded-0"><?= isset($meta['comment']) ? htmlspecialchars($meta['comment']) : "" ?></textarea>
            </div>
        </div>
    </form>
</div>


<script>
   function net_pay() {
    var net_amt = parseFloat($('#net_amt').val()) || 0;
    var vat_deduction = parseFloat($('#vat_deduction').val()) || 0;
    var it_deduction = parseFloat($('#it_deduction').val()) || 0;
    var sc_deduction = parseFloat($('#sc_deduction').val()) || 0;
    var security_deduction = parseFloat($('#security_deduction').val()) || 0;
    var comm_deduction = parseFloat($('#comm_deduction').val()) || 0;

    var total = net_amt + vat_deduction + it_deduction + sc_deduction + security_deduction + comm_deduction;

    $('#gross_amt').val(total.toFixed(2));
}

$(document).ready(function() {
    $('.select2').select2({
        placeholder: 'Please select here',
        allowClear: true,
        width: '100%'
    });
});


</script>

<script>
$(document).ready(function(){

    $('#manage-entry').submit(function(e){
        e.preventDefault();

        start_loader();

        $.ajax({
            url: _base_url_ + "classes/Master.php?f=save_voucher",
            type: 'POST',
            data: new FormData(this),
            dataType: 'json',
            cache: false,
            contentType: false,
            processData: false,

            success: function(resp){

                console.log(resp);

                if(resp.status == 'success'){
                    alert(resp.msg);
                    location.reload();
                }else{
                    alert(resp.msg + "\nError: " + (resp.error || resp.err || 'Unknown error'));
                }

                end_loader();
            },

            error: function(xhr, status, error){

                console.log(xhr.responseText);
                console.log(error);

                alert(
                    "AJAX Error!\n" +
                    "Status: " + status + "\n" +
                    "Error: " + error + "\n" +
                    xhr.responseText
                );

                end_loader();
            }
        });
    });

});
</script>