
<style>
    input[type='file'] {
  width: 95px;
 }
</style>

	<div class="card classEmployeesModify">  
					<?PHP
						include('template/card_head_control.inc');
					?>

					<div class="px-3 pt-2">
						<ul class="nav nav-pills thc-nav-pills mb-0" id="employeeMainTabs">
							<li class="nav-item">
								<a class="nav-link active" data-toggle="tab" href="#tab_employee_form">
									<i class="icon-user-plus mr-2"></i> Employee Details
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" data-toggle="tab" href="#tab_employee_attachments">
									<i class="icon-attachment mr-2"></i> Add Attachments & Documents
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" data-toggle="tab" href="#tab_employee_type">
									<i class="icon-users4 mr-2"></i> Employee Type
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" data-toggle="tab" href="#tab_employee_bulk_import">
									<i class="icon-file-spreadsheet mr-2"></i> Bulk Import Employees
								</a>
							</li>
						</ul>
					</div>

					<div class="tab-content">
						<!-- TAB 1: Add/Edit Employee Form -->
						<div class="tab-pane fade show active" id="tab_employee_form">
							<div class="card-body">
						<div class="row">
							<div class="col-md-12">
								<div class="form-group row">
										<div class="col-xl-3 col-lg-3 col-md-6 col-sm-12" >
    										<span class="form-text text-muted font-weight-bold" style="color:black;"><font color="black">Employee Name &nbsp;<span style="color:red;">*</span></font></span>
    										<input type="text" class="form-control " id="txt_emp_name" placeholder="Employee Name" tabindex=1>
    											
    								        <input type="hidden" class="form-control text-uppercase" id="txt_emp_id">
    									</div>
    								
 						               <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
    										<span class="form-text text-muted font-weight-bold"><font color="black">Employee Password&nbsp;<span style="color:red;">*</span></font></span>    
    										 <input type="text" class="form-control " id="txt_emp_password" placeholder="Employee Password" value="12345" tabindex=2>
    									     	
    									</div>
								        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12" >
    									<span class="form-text text-muted font-weight-bold" style="color:black;"><font color="black">Contact Number&nbsp;<span style="color:red;">*</span></font></span>
    										<input type="text"  class="form-control " id="txt_emp_contact_no"    onkeypress="return event.charCode >= 48 && event.charCode <= 57" maxlength="10" placeholder="Contact Number" tabindex=3>
    											
    									</div>
    										<div class="col-xl-3 col-lg-3 col-md-6 col-sm-12" >
    									<span class="form-text text-muted font-weight-bold" style="color:black;"><font color="black">Email Id</font></span>
    										<input type="text" class="form-control" id="txt_emp_email_id" placeholder="Email Id" tabindex=4>
    											
    									</div>
    									 <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
    									     <span class="form-text text-muted font-weight-bold"><font color="black">Address</font></span>  
    										<textarea rows="1" class="form-control " id="txt_emp_address" placeholder="Address" tabindex=5></textarea>
    											  
    							        </div>
    									<div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
    									    <span class="form-text text-muted font-weight-bold"><font color="black">Date of Join&nbsp;<span style="color:red;">*</span></font></span>
        										<input class="form-control" type="date" id="emp_joining_date"  tabindex=6>
        										
        									
        								</div>
        								
    								<div class="col-xl-3 col-lg-3 col-md-6 col-sm-12" >
    										<span class="form-text text-muted font-weight-bold" style="color:black;"><font color="black">CPR Number&nbsp;<span style="color:red;">*</span></font></span>
    										<input type="text"  class="form-control " id="txt_cpr_no" onkeypress="return event.charCode >= 48 && event.charCode <= 57" placeholder="CPR Number" tabindex=7>
    											
    									</div>
    									 <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
        										<span class="form-text text-muted font-weight-bold"><font color="black">CPR Expiry Date&nbsp;<span style="color:red;">*</span></font></span>
        										<input class="form-control" type="date" id="emp_cpr_expiry_date" tabindex=8>
        										
        									
        								</div>
        									<div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
    										    	<span class="form-text text-muted font-weight-bold"><font color="black">Passport Number&nbsp;<span style="color:red;">*</span></font></span>    
    										<input type="text"  class="form-control " id="txt_emp_passport_no"  placeholder="Passport Number" tabindex=9>
    										
    									</div>
    									
    									
        								<div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
        								
        								<span class="form-text text-muted font-weight-bold"><font color="black">Visa Validity Upto&nbsp;<span style="color:red;">*</span></font></span>
        										<input class="form-control" type="date" id="emp_visa_validity" tabindex=10>
        										
        									
        								</div>
                                       <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">	<span class="form-text text-muted font-weight-bold"><font color="black">Blood Group&nbsp;</font></span>
                                         <select data-placeholder="Select Blood Group" id="select_employee_blood_group" class="form-control form-control-select2" data-fouc tabindex=11>
                                             <option value="NA">Select</option>
                                                <option value="A+">A+</option>
                                                <option value="B+">B+</option>
                                                <option value="AB+">AB+</option>
                                                <option value="O+">O+</option>
                                                <option value="A-">A-</option>
                                                <option value="B-">B-</option>
                                                <option value="AB-">AB-</option>
                                                <option value="O-">O-</option>
                                            
                                           
                                          </select>
                                         	
                                    </div>
                                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
                                    <span class="form-text text-muted font-weight-bold"><font color="black">Native Number&nbsp;</font></span> 
									<input type="text"  class="form-control " id="txt_emp_native_no"  placeholder="Native Number" tabindex=12>
										   
								</div>
								<div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
								    <span class="form-text text-muted font-weight-bold"><font color="black">Native Address</font></span> 
									<textarea rows="1" class="form-control " id="txt_emp_native_address" placeholder="Native Address" tabindex=13></textarea>
    									   
    							</div>
								<div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
								    <span class="form-text text-muted font-weight-bold"><font color="black">Visa Type&nbsp;</font></span>	
									 <select data-placeholder="Select visa_type" id="select_employee_visa_type" class="form-control form-control-select2" tabindex=14 data-fouc>
										 <option value="NA">Select</option>
										 <option value="Residence Permit">Residence Permit</option>
											<!--<option value="VISA">VISA</option>-->
											<option value="FLEXI">FLEXI</option>
											<option value="OTHERS">OTHERS</option>
									  </select>
										
								</div>
								<div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
								    <span class="form-text text-muted font-weight-bold"><font color="black">Driving License&nbsp;</font></span>	
							        	<div class="form-check  " style="padding-top:-10px">
										<label class="form-check-label ">
											 
											<input type="checkbox" class="form-check-input"  id="chk_driving" name="chk_driving" tabindex=15>
											Check if the employee has valid driving license
											
										</label>
									</div>
										
								</div>
								<div class="col-xl-3 col-lg-3 col-md-6 col-sm-12"  style="display:none;" id="div_emp_code">
    									    <span class="form-text text-muted font-weight-bold"><font color="black">Employee Code&nbsp;<span style="color:red;">*</span></font></span> 
    										 <input type="text" class="form-control " id="txt_emp_code" placeholder="Employee Code" readonly="readonly">
    									     	   
    									</div>
								</div>
								
								
								
								
							</div>
						</div>
						<div class="row">
						    <?PHP include("employee_type_combo.php"); ?>
						      
						    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12" id="div_select_emp_tech_type">
						        <span class="form-text text-muted font-weight-bold"><font color="black">Technician Type&nbsp;<span style="color:red;">*</span></font></span>	
                                <select data-placeholder="Select Technician Type" id="select_emp_tech_type" class="form-control form-control-select2" data-fouc>
                                    <option value="select">Select</option>
                                    <option value="Floating">Floating</option>
                                    <option value="Resident/Stationed">Resident/Stationed</option>
                                </select>
                            </div>
						     	
						    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12" id="div_employee_image">
                    			<span class="form-text text-muted font-weight-bold"><font color="black">Employee Image&nbsp;</font></span>	
                    			<div class="d-flex align-items-center">
                    			    <div style="flex: 1;">
                    			        <input type="file" class="form-input-styled" id="session_image" accept="image/*" title="&nbsp;" tabindex="17" data-fouc="" />
                    			    </div>
                    			    <div id="img_preview" style="width:36px;height:36px;margin-left:8px;display:flex;align-items:center;justify-content:center;"></div>
                    			</div>
                    			<p id="emp_img_name" class="mb-0 small text-muted"></p>
    						</div>

						    <!-- Action Buttons in 4th Column -->
						    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 ml-auto text-right align-self-end pb-1" id="div_action_buttons">
						        <button type="button" id="btn_employee_add" class="btn bg-teal-400"><b><i class="icon-floppy-disk"></i></b>&nbsp;&nbsp;Save</button>
						        <button type="button" id="btn_employee_edit" class="btn bg-warning-400"><b><i class="icon-database-edit2"></i></b>&nbsp;&nbsp;Update</button>
						        <button type="button" id="btn_employee_new" class="btn btn-primary"><b><i class="icon-book"></i></b>&nbsp;&nbsp;New</button>
						    </div>
						</div>
						<div class="row mt-2">
						    <?PHP include("tech_expertise_combo.php"); ?>
						</div>

							</div>
						</div>

						<!-- TAB 2: Employee Attachments & Documents -->
						<div class="tab-pane fade" id="tab_employee_attachments">
							<div class="card-body">
								<form id="form_employee_attachment" method="POST" enctype="multipart/form-data">
									<div class="row align-items-end">
										<div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 form-group">
											<span class="form-text text-muted font-weight-bold"><font color="black">Select Employee <span style="color:red;">*</span></font></span>
											<select id="select_attach_employee" name="employee_id" class="form-control form-control-select2" data-placeholder="Select Employee" data-fouc required>
												<option value="">Select Employee</option>
												<?PHP
												if (!isset($varDBConnection)) {
													include_once(__DIR__ . '/../../model/db_connection/connection.php');
													$DBConnAtt = new DBConnection();
													$varDBConnAtt = $DBConnAtt->ConnectToMYSQL();
												} else {
													$varDBConnAtt = $varDBConnection;
												}
												$res_emp_att = mysqli_query($varDBConnAtt, "SELECT employee_id, employee_code, employee_name FROM tbl_employees WHERE employee_status='Active' ORDER BY employee_name ASC");
												if ($res_emp_att) {
													while ($r_emp = mysqli_fetch_assoc($res_emp_att)) {
														echo '<option value="' . $r_emp['employee_id'] . '">' . htmlspecialchars($r_emp['employee_code'] . ' - ' . $r_emp['employee_name']) . '</option>';
													}
												}
												?>
											</select>
										</div>

										<div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 form-group">
											<span class="form-text text-muted font-weight-bold"><font color="black">Document Type / Name <span style="color:red;">*</span></font></span>
											<select id="select_attach_doc_name" name="document_type" class="form-control form-control-select2" data-placeholder="Select Document Type" data-fouc required>
												<option value="Passport">Passport</option>
												<option value="Driving License">Driving License</option>
												<option value="CPR Card">CPR Card</option>
												<option value="Visa / Work Permit">Visa / Work Permit</option>
												<option value="Insurance Policy">Insurance Policy</option>
												<option value="Contract / Agreement">Contract / Agreement</option>
												<option value="Educational Certificate">Educational Certificate</option>
												<option value="Company Asset List">Company Asset List</option>
												<option value="Other Document">Other Document</option>
											</select>
										</div>

										<div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 form-group">
											<span class="form-text text-muted font-weight-bold"><font color="black">Expiry Date</font></span>
											<input type="date" class="form-control" id="txt_attach_expiry_date" name="expiry_date">
										</div>

										<div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 form-group">
											<span class="form-text text-muted font-weight-bold"><font color="black">Attach Document File <span style="color:red;">*</span></font></span>
											<input type="file" class="form-control-file" id="file_attach_doc" name="doc_file" required accept=".pdf,.png,.jpg,.jpeg,.doc,.docx" style="width:100%;">
										</div>

										<div class="col-xl-9 col-lg-9 col-md-8 col-sm-12 form-group mb-xl-0">
											<span class="form-text text-muted font-weight-bold"><font color="black">Remarks / Document Notes</font></span>
											<input type="text" class="form-control" id="txt_attach_remarks" name="remarks" placeholder="Optional reference or document notes...">
										</div>

										<div class="col-xl-3 col-lg-3 col-md-4 col-sm-12 form-group mb-xl-0 text-right">
											<button type="submit" id="btn_upload_attachment" class="btn bg-teal-400 btn-block">
												<b><i class="icon-upload mr-2"></i></b> Upload Attachment
											</button>
										</div>
									</div>
								</form>

								<!-- Bulk Upload Attachments (CSV + ZIP) -->
								<div class="card border-left-teal mt-3 mb-3">
									<div class="card-header bg-light py-2 d-flex align-items-center justify-content-between">
										<h6 class="card-title font-weight-semibold mb-0">
											<i class="icon-folder-upload mr-2 text-teal-600"></i> Bulk Upload Attachments (CSV + ZIP)
										</h6>
										<div>
											<button type="button" id="btn_download_att_template" class="btn btn-sm btn-outline-teal mr-2">
												<i class="icon-download4 mr-1"></i> Download Attachment CSV Template
											</button>
											<button type="button" class="btn btn-sm btn-light" data-toggle="collapse" data-target="#collapse_bulk_attachments">
												<i class="icon-arrow-down12"></i> Toggle
											</button>
										</div>
									</div>
									<div id="collapse_bulk_attachments" class="collapse">
										<div class="card-body py-3">
											<p class="text-muted small mb-2">
												Upload a CSV (<code>employee_code,document_type,expiry_date,file_name,remarks</code>) and a <code>.zip</code> archive containing all referenced files (<code>.pdf, .png, .jpg, .jpeg, .doc, .docx</code>). Existing employees are matched by <code>employee_code</code> (e.g. <code>CG-THC-0042</code>).
											</p>
											<form id="form_bulk_employee_attachments" method="POST" enctype="multipart/form-data">
												<div class="row align-items-end">
													<div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 form-group mb-xl-0">
														<span class="form-text text-muted font-weight-bold"><font color="black">Attachments CSV File <span style="color:red;">*</span></font></span>
														<input type="file" class="form-control-file" id="file_bulk_att_csv" name="csv_file" accept=".csv" required style="width:100%;">
													</div>
													<div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 form-group mb-xl-0">
														<span class="form-text text-muted font-weight-bold"><font color="black">Documents ZIP Archive <span style="color:red;">*</span></font></span>
														<input type="file" class="form-control-file" id="file_bulk_att_zip" name="zip_file" accept=".zip" required style="width:100%;">
													</div>
													<div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 form-group mb-xl-0 text-right">
														<button type="button" id="btn_validate_bulk_att" class="btn btn-outline-primary mr-1">
															<i class="icon-checkmark3 mr-1"></i> Validate
														</button>
														<button type="submit" id="btn_submit_bulk_att" class="btn bg-teal-400">
															<i class="icon-upload mr-1"></i> Bulk Upload Attachments
														</button>
													</div>
												</div>
											</form>
											<div id="bulk_att_result_box" class="mt-3" style="display:none;"></div>

											<!-- In-App Guideline & Procedure for Bulk Attachments -->
											<div class="mt-3">
												<a class="small font-weight-semibold text-primary" data-toggle="collapse" href="#guide_bulk_att_procedure" role="button" aria-expanded="false">
													<i class="icon-info22 mr-1"></i> View Bulk Attachment Upload Guidelines &amp; Procedure
												</a>
												<div class="collapse mt-2" id="guide_bulk_att_procedure">
													<div class="alert alert-light border mb-0 small">
														<div class="row">
															<div class="col-md-6">
																<p class="font-weight-bold mb-1">Step-by-Step Procedure:</p>
																<ol class="pl-3 mb-2">
																	<li>Click <strong>Download Attachment CSV Template</strong> and open it in Excel.</li>
																	<li>Fill one row per document using the employee's live <code>employee_code</code> (e.g., <code>CG-THC-0042</code>).</li>
																	<li>Save the file as <strong>CSV (UTF-8)</strong> (<code>.csv</code>).</li>
																	<li>Place all document files (<code>.pdf, .png, .jpg, .jpeg, .doc, .docx</code>) in a single <code>.zip</code> archive.</li>
																	<li>Select both files and click <strong>Validate</strong> to check for missing files or invalid codes.</li>
																	<li>Once validation passes, click <strong>Bulk Upload Attachments</strong>.</li>
																</ol>
															</div>
															<div class="col-md-6">
																<p class="font-weight-bold mb-1">Important Rules:</p>
																<ul class="pl-3 mb-0">
																	<li><strong>Employee Code (No Duplicates):</strong> Must match an active employee's existing <code>CG-THC-XXXX</code> code. This upload only attaches documents to that existing employee and never creates duplicate employee records or codes.</li>
																	<li><strong>Document Types:</strong> Use <code>Passport</code>, <code>CPR Card</code>, <code>Visa / Work Permit</code>, <code>Driving License</code>, <code>Insurance Policy</code>, <code>Contract / Agreement</code>, <code>Educational Certificate</code>, <code>Company Asset List</code>, or <code>Other Document</code>.</li>
																	<li><strong>Dates:</strong> Format <code>expiry_date</code> as <code>YYYY-MM-DD</code> (leave blank if not applicable).</li>
																	<li><strong>File Name:</strong> Must match the exact filename inside the ZIP (e.g., <code>CG-THC-0042_cpr.pdf</code>).</li>
																</ul>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>

								<hr class="my-3">

								<div class="d-flex align-items-center justify-content-between mb-2">
									<h6 class="font-weight-semibold mb-0"><i class="icon-files-empty mr-2"></i> Uploaded Employee Attachments & Documents</h6>
									<div class="form-inline">
										<label class="mr-2 font-weight-bold">Filter by Employee:</label>
										<div style="min-width: 250px;">
											<select id="select_filter_attachment_emp" class="form-control form-control-select2" data-placeholder="All Employees" data-fouc>
												<option value="0">All Employees</option>
												<?PHP
												mysqli_data_seek($res_emp_att, 0);
												while ($r_emp = mysqli_fetch_assoc($res_emp_att)) {
													echo '<option value="' . $r_emp['employee_id'] . '">' . htmlspecialchars($r_emp['employee_code'] . ' - ' . $r_emp['employee_name']) . '</option>';
												}
												?>
											</select>
										</div>
									</div>
								</div>

								<div class="table-responsive">
									<table class="table table-bordered table-striped table-hover" id="tbl_employee_attachments" style="width:100%;">
										<thead>
											<tr>
												<th>Sl. No.</th>
												<th>Emp. Code</th>
												<th>Emp. Name</th>
												<th>Document Type</th>
												<th>Expiry Date</th>
												<th>Remarks</th>
												<th>Attachment File</th>
												<th>Uploaded Date</th>
												<th>Action</th>
											</tr>
										</thead>
										<tbody></tbody>
									</table>
								</div>
							</div>
						</div>

						<!-- TAB 3: Employee Type Master -->
						<div class="tab-pane fade" id="tab_employee_type">
							<div class="card-body">
								<!-- Add / Edit Employee Type Form -->
								<form id="form_employee_type" onsubmit="return false;">
									<input type="hidden" id="txt_emp_type_id" value="">
									<div class="row align-items-end">
										<div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 form-group">
											<span class="form-text text-muted font-weight-bold"><font color="black">Employee Type Name <span style="color:red;">*</span></font></span>
											<input type="text" class="form-control" id="txt_emp_type_name" placeholder="e.g. Supervisor, Technician, Driver, Administrator" required>
										</div>
										<div class="col-xl-5 col-lg-5 col-md-6 col-sm-12 form-group">
											<span class="form-text text-muted font-weight-bold"><font color="black">Description / Remarks</font></span>
											<input type="text" class="form-control" id="txt_emp_type_description" placeholder="Optional notes or job scope description...">
										</div>
										<div class="col-xl-3 col-lg-3 col-md-12 col-sm-12 form-group text-right">
											<button type="button" id="btn_emp_type_add" class="btn bg-teal-400 font-weight-semibold">
												<b><i class="icon-floppy-disk mr-1"></i></b> Save
											</button>
											<button type="button" id="btn_emp_type_edit" class="btn bg-warning-400 font-weight-semibold" style="display:none;">
												<b><i class="icon-database-edit2 mr-1"></i></b> Update
											</button>
											<button type="button" id="btn_emp_type_new" class="btn btn-light font-weight-semibold ml-1" style="display:none;">
												<b><i class="icon-reload-alt mr-1"></i></b> Cancel
											</button>
										</div>
									</div>
								</form>

								<hr class="my-3">

								<div class="d-flex align-items-center justify-content-between mb-2">
									<h6 class="font-weight-semibold mb-0"><i class="icon-users4 mr-2"></i> List of Employee Types</h6>
								</div>

								<table class="table datatable-selection-single" id="tbl_employee_types" style="width:100%;">
									<thead>
										<tr>
											<th style="width: 60px; text-align:center;">Sl. No.</th>
											<th>Employee Type Name</th>
											<th>Description</th>
											<th style="width: 170px; text-align:center;">Assigned Employees</th>
											<th style="width: 110px; text-align:center;">Status</th>
											<th style="width: 100px; text-align:center;">Action</th>
										</tr>
									</thead>
									<tbody></tbody>
								</table>
							</div>
						</div>

						<!-- TAB 4: Bulk Import Employees (CSV + ZIP) -->
						<div class="tab-pane fade" id="tab_employee_bulk_import">
							<div class="card-body">
								<div class="d-flex align-items-center justify-content-between flex-wrap mb-3">
									<div>
										<h6 class="font-weight-semibold mb-1"><i class="icon-file-spreadsheet mr-2 text-teal-600"></i> Bulk Import Employees & Documents</h6>
										<p class="text-muted small mb-0">
											Leave <code>employee_code</code> blank to create new employees (auto-generates <code>CG-THC-XXXX</code> &amp; login), or provide an existing <code>employee_code</code> to attach documents to live staff.
										</p>
									</div>
									<button type="button" id="btn_download_emp_template" class="btn btn-sm btn-outline-teal mt-2 mt-md-0">
										<i class="icon-download4 mr-1"></i> Download Employee CSV Template
									</button>
								</div>

								<form id="form_bulk_import_employees" method="POST" enctype="multipart/form-data">
									<div class="row align-items-end">
										<div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 form-group mb-xl-0">
											<span class="form-text text-muted font-weight-bold"><font color="black">Employees CSV File <span style="color:red;">*</span></font></span>
											<input type="file" class="form-control-file" id="file_bulk_emp_csv" name="csv_file" accept=".csv" required style="width:100%;">
										</div>
										<div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 form-group mb-xl-0">
											<span class="form-text text-muted font-weight-bold"><font color="black">Documents ZIP Archive (Optional)</font></span>
											<input type="file" class="form-control-file" id="file_bulk_emp_zip" name="zip_file" accept=".zip" style="width:100%;">
										</div>
										<div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 form-group mb-xl-0 text-right">
											<button type="button" id="btn_validate_bulk_emp" class="btn btn-outline-primary mr-1">
												<i class="icon-checkmark3 mr-1"></i> Validate (Dry Run)
											</button>
											<button type="submit" id="btn_submit_bulk_emp" class="btn bg-teal-400">
												<i class="icon-upload mr-1"></i> Import Employees
											</button>
										</div>
									</div>
								</form>

								<div id="bulk_emp_result_box" class="mt-3" style="display:none;"></div>

								<!-- In-App Guideline & Procedure for Bulk Employee Import -->
								<div class="card border-left-primary mt-4 mb-0">
									<div class="card-header bg-light py-2 d-flex align-items-center justify-content-between">
										<h6 class="card-title font-weight-semibold mb-0">
											<i class="icon-book mr-2 text-primary"></i> Employee Import Guidelines &amp; Procedure
										</h6>
										<button type="button" class="btn btn-sm btn-light" data-toggle="collapse" data-target="#collapse_emp_import_guide">
											<i class="icon-arrow-down12"></i> Show / Hide
										</button>
									</div>
									<div id="collapse_emp_import_guide" class="collapse show">
										<div class="card-body py-3 small">
											<div class="row">
												<div class="col-lg-6 mb-3 mb-lg-0">
													<h6 class="font-weight-bold text-dark mb-2">Step-by-Step Import Procedure</h6>
													<ol class="pl-3 mb-2">
														<li><strong>Download Template:</strong> Click <em>Download Employee CSV Template</em> above and open it in Excel/LibreOffice.</li>
														<li><strong>Handle <code>employee_code</code> Safely:</strong>
															<ul class="pl-3">
																<li><strong>New Employees:</strong> Leave <code>employee_code</code> <strong>blank</strong>. The system auto-generates <code>CG-THC-XXXX</code> and creates the login account.</li>
																<li><strong>Existing Live Staff:</strong> Enter their exact <code>CG-THC-XXXX</code> code to attach documents without creating duplicates.</li>
															</ul>
														</li>
														<li><strong>Save as CSV (UTF-8):</strong> Keep all header names unchanged and format all dates as <code>YYYY-MM-DD</code>.</li>
														<li><strong>Prepare Documents ZIP (Optional):</strong> Put all Passport, CPR, Visa, and Company Asset List files inside one <code>.zip</code> archive and enter the exact filenames in the CSV.</li>
														<li><strong>Validate First:</strong> Click <strong>Validate (Dry Run)</strong> and fix any reported row errors before importing.</li>
														<li><strong>Import &amp; Verify:</strong> Click <strong>Import Employees</strong>, then verify records in <em>List of Employees</em> and <em>Add Attachments &amp; Documents</em>.</li>
													</ol>
												</div>
												<div class="col-lg-6">
													<h6 class="font-weight-bold text-dark mb-2">Field &amp; Document Rules</h6>
													<ul class="pl-3 mb-2">
														<li><strong>Required for New Employees:</strong> <code>employee_name</code>, <code>employee_contact_no</code> (digits only), <code>joining_date</code>, <code>cpr_no</code> (unique), <code>cpr_expiry_date</code>, <code>passport_no</code>, <code>visa_validity_on</code>, <code>employee_type_name</code>.</li>
														<li><strong>Technicians:</strong> Set <code>technician_type</code> to <code>Floating</code> or <code>Resident/Stationed</code>; separate multiple <code>expertise_names</code> with <code>|</code> (e.g., <code>AC|Electrical</code>).</li>
														<li><strong>Dropdown Values:</strong> <code>blood_group</code> (<code>A+</code>, <code>B+</code>, <code>AB+</code>, <code>O+</code>, <code>A-</code>, <code>B-</code>, <code>AB-</code>, <code>O-</code>, <code>NA</code>); <code>visa_type</code> (<code>Residence Permit</code>, <code>FLEXI</code>, <code>OTHERS</code>, <code>NA</code>); <code>is_driving_license</code> (<code>Yes</code>/<code>No</code>).</li>
														<li><strong>Supported Files in ZIP:</strong> <code>.pdf</code>, <code>.png</code>, <code>.jpg</code>, <code>.jpeg</code>, <code>.doc</code>, <code>.docx</code>.</li>
														<li><strong>How Employee Code Duplication Is Prevented:</strong>
															<ul class="pl-3">
																<li><strong>Auto-Generated Codes:</strong> When <code>employee_code</code> is blank, the system generates <code>CG-THC-XXXX</code> from the unique database <code>employee_id</code>—manual codes are never used for new hires.</li>
																<li><strong>Duplicate CPR Block:</strong> The validator checks every <code>cpr_no</code> against both the live database and other rows in the CSV, blocking re-imports of the same person.</li>
																<li><strong>Existing Code Lookup:</strong> When an existing <code>employee_code</code> is provided, the system only attaches documents to that record and never creates a duplicate employee. Unknown codes are rejected.</li>
															</ul>
														</li>
														<li><strong>Recommended Batch Size:</strong> 50–100 employees per upload when attaching large document ZIPs.</li>
													</ul>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
	</div>
				
				
				
	<!-- Single row selection -->
				<div class="card" style="overflow:visible;">
					<div class="card-header header-elements-inline">
						<h5 class="card-title">List of Employees <button type="button" class="btn bg-indigo-400 ml-3" id="btn_leave_calendar"><i class="icon-calendar3 mr-2"></i> View Leave Calendar</button></h5>
						<div class="header-elements">
							<div class="list-icons">
		                		<a class="list-icons-item" data-action="collapse"></a>
		                		<a class="list-icons-item" data-action="reload"></a>
		                		<a class="list-icons-item" data-action="remove"></a>
		                	</div>
	                	</div>
					</div>

				

					<table class="table datatable-selection-single" id="list_of_employees">
						<thead>
							<tr>
							    <th></th>
							    <th>Sl. No.</th>
							    <th></th>
				                <th>Emp. Name</th>
				                <th>Emp. Type</th>
				                <th>Emp. Code</th>
				               
				                <th>Emp. Image</th>
				                <th>Status</th>
				                <th>Action</th>
				            </tr>
						</thead>
						<tbody>
							
				               
						</tbody>
						<tfoot>
                            <tr>
                    			<th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                               
                                
                            </tr>
                        </tfoot>
					</table>
				</div>
				<!-- /single row selection -->
				