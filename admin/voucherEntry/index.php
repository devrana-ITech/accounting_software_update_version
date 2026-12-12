
<style>
	th.p-0, td.p-0{
		padding: 0 !important;
	}

.form-container {
	width: 100%;
	display: flex;
	flex-wrap: wrap; /* Allow items to wrap to the next line if needed */
	gap: 10px; /* Adjust spacing between items as needed */
}

/* Style for the side-by-side input boxes */
.side-by-side {
	flex: 1; /* Grow to take available space */
}

/* Style for the full-width input box */
.full-width {
	flex: 2; /* Grow to take more available space */
	width: 100%; /* Take 100% of available width */
}	

	select {
      background: #f0dcf7;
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
<div class="card card-outline card-primary">
	<div class="card-header">
		<h3 class="card-title"> Voucher Entries</h3>
		<div class="card-tools">
			<button class="btn btn-primary btn-flat btn-sm" id="create_new" type="button"><i class="fa fa-pen-square"></i> Voucher Entry</button>
		</div>
	</div>
	<div class="card-body">
        <div class="container-fluid">
		<table class="table table-bordered table-hover table-striped">
				<colgroup>
					<col width="5%">
					<col width="9%">
					<col width="6%">
					<col width="5%">
					<col width="6%">
					<col width="6%">
					<col width="6%">
					<col width="6%">
					<col width="6%">
					<col width="6%">
					<col width="11%">
					<col width="8%">
					<col width="12%">
					<col width="6%">
				</colgroup>
				<thead>
					<tr class="bg-gradient-primary text-light">
						<th class="text-center">#</th>
						<th class="text-center">Date</th>
						<th class="text-center">DIL/NON-DIL</th>
						<th class="text-center">Voucher Number</th>
						<th class="text-center">Net Amount</th>
						<th class="text-center">Vat</th>
						<th class="text-center">IT</th>
						<th class="text-center">SC</th>
						<th class="text-center">Security</th>
						<th class="text-center">Commission</th>
						<th class="text-center">Gross Amount</th>
						<th class="text-center">Dollar</th>
						<th class="text-center">Comment</th>
						<th class="text-center">Action</th>
					</tr>
				</thead>
				<tbody>
					<?php 
						$i = 1;
						$qry = $conn->query("SELECT * from `voucher_entries` order by `id` asc ");
						while($row = $qry->fetch_assoc()):
					?>
						<tr>
							<td class="text-center"><?php echo $i++; ?></td>
							<td class="text-center"><?php echo ucwords($row['journal_date']) ?></td>
							<td class="text-center"><?php echo $row['dli_type'] ?></td>
							<td class="text-center"><?php echo ucwords($row['voucher_number']) ?></td>
							<td class="text-center"><?php echo $row['net_amt'] ?></td>
							<td class="text-center"><?php echo $row['vat_deduction'] ?></td>
							<td class="text-center"><?php echo $row['it_deduction'] ?></td>
							<td class="text-center"><?php echo $row['sc_deduction'] ?></td>
							<td class="text-center"><?php echo $row['security_deduction'] ?></td>
							<td class="text-center"><?php echo $row['comm_deduction'] ?></td>
							<td class="text-center"><?php echo $row['gross_amt'] ?></td>
							<td class="text-center"><?php echo $row['dollar'] ?></td>
							<td class="text-center"><?php echo $row['comment'] ?></td>
							
							
							<td align="center">
								<button type="button" class="btn btn-flat btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown">
									Action
								<span class="sr-only">Toggle Dropdown</span>
								</button>
								<div class="dropdown-menu" role="menu">
								<div class="dropdown-divider"></div>
								<a class="dropdown-item edit_data" href="javascript:void(0)" data-id ="<?php echo $row['id'] ?>"><span class="fa fa-edit text-primary"></span> Edit</a>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item delete_data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>"><span class="fa fa-trash text-danger"></span> Delete</a>
								</div>
							</td>
						</tr>
					<?php endwhile; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<hr class="border-border bg-primary">

<script>
	$(document).ready(function(){
		$('#create_new').click(function(){
			uni_modal("New Voucher Entry","voucherEntry/create_voucher.php",'large')
		})
		$('.edit_data').click(function(){
			uni_modal("Edit Debit Voucher Entry","voucherEntry/create_voucher.php?id="+$(this).attr('data-id'),"large")
		})/*
		$('.duplicate_data').click(function(){
			uni_modal("Duplicate Debit Voucher Entry","journalsDebitVoucher/manage_journal_dup.php?id="+$(this).attr('data-id'),"large")
		}) */
		$('.delete_data').click(function(){
			_conf("Are you sure to delete this Voucher Entry permanently?","delete_voucher_entry",[$(this).attr('data-id')])
		})
		
		$('.table td,.table th').addClass('py-1 px-2 align-middle')
		
		$('.table').dataTable({
            columnDefs: [
                { orderable: true,  ordering: true, sorting: true, targets: 2 }
            ],
        });
	})
	
	function delete_voucher_entry($id){
		start_loader();
		$.ajax({
			url:_base_url_+"classes/Master.php?f=delete_voucher",
			method:"POST",
			data:{id: $id},
			dataType:"json",
			error:err=>{
				console.log(err)
				alert_toast("An error occured.",'error');
				end_loader();
			},
			success:function(resp){
				if(typeof resp== 'object' && resp.status == 'success'){
					location.reload();
				}else{
					alert_toast("An error occured.",'error');
					end_loader();
				}
			}
		})
	}
</script>

