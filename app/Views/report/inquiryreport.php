<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <div class="my-auto">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?php echo base_url();?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Inquiry Report</li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body"> 
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="from-label" >Start Date</label>
                                        <input type="date" id ="sdate" value="<?php echo $data['sd']?>" class="form-control"> 
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="from-label" >End Date</label>
                                        <input type="date" id ="ldate" value="<?php echo $data['ld']?>" class="form-control"> 
                                    </div>
                                </div>     

                                <div class="col-md-4">
                                   <div class="form-group">
                                      <label>Inquiry Journey</label>
                                      <select class="form-control js-example-basic-single" id="inquiryjourney">
                                         <option value="all" <?php if ($data['ijid'] == 'all'): ?>
                                             selected
                                            <?php endif ?>>All Inquiry Journey</option>
                                                <?php if(is_array($data['inquiryjourney_list'])){
                                                      foreach ($data['inquiryjourney_list'] as $ij) {?>
                                                    <option value="<?php echo $ij['ij_id']; ?>" <?php if ($data['ijid'] == $ij['ij_id']): ?>
                                                    selected
                                                <?php endif ?>><?php echo $ij['ij_name'];?></option>
                                            <?php } }?>
                                      </select>
                                   </div>
                                </div>                           

                                <div class="col-md-3">
                                    <button class="btn btn-success btn-wave" id="inquiryreportbtn">View Reports</button>
                                </div>                                    
                            </div>
                            <?php form_close(); ?> 
                            <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="buttons-datatables" class="display table table-bordered dt-responsive  nowrap table-striped align-middle " style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>SR No.</th>
                                                    <th>Date</th>
                                                    <th>Name</th>
                                                    <th>Mobile</th>
                                                    <th>Email</th>
                                                    <th>What Was Asked / Narration</th>
                                                    <th>Assigned Staff</th>
                                                    <th>Services</th>
                                                    <th>Stage Reached</th>
                                                    <th>Next Follow-Up</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                    $i = 1;
                                                    if(is_array($data['inquiry_report'])):
                                                    foreach ($data['inquiry_report'] as $ir): 
                                                ?>
                                                <tr>
                                                    <td><?php echo $i++?></td>                                                    
                                                    <td><?php echo date('d-m-Y',strtotime($ir['i_date']));?></td>
                                                    <td><?php echo esc($ir['i_name']);?></td>
                                                    <td><?php echo esc($ir['i_isdcode'].'-'.$ir['i_mobile']);?></td>
                                                    <td><?php echo esc($ir['i_email']);?></td>
                                                    <td><?php echo esc(($ir['i_asked'] ?? '') ?: $ir['i_desc']);?></td>
                                                    <td><?php echo esc(($ir['st_name'] ?? '') ?: 'Unassigned');?></td>
                                                    <td><?php echo esc($ir['s_name'] ?: '-');?></td>
                                                    <td><span class="badge bg-primary"><?php echo esc($ir['ij_name']);?></span></td>
                                                    <td><?php echo !empty($ir['i_followupdate']) ? date('d-m-Y', strtotime($ir['i_followupdate'])) : '-';?></td>
                                                </tr>
                                            
                                                <?php 
                                                    endforeach;
                                                    endif;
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
<!-- End::app-content -->
<script>
    $(document).ready(function(e){
        $("#inquiryreportbtn").click(function(e){
            sdate = $("#sdate").val();
            ldate = $("#ldate").val();
            inquiryjourney = $("#inquiryjourney").val();            
           window.location.href = base_url+'inquiryreport/'+sdate+'/'+ldate+'/'+inquiryjourney;           
        });
    });
</script>

    
  