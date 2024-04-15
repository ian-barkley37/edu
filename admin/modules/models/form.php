<?php
$module_name = "models";
$use_save_absolute = true;
require_once(__DIR__."/../../inc/restrict.php");
require_once(__DIR__."/../../inc/includes.php");
require_once(__DIR__."/../../inc/header.php");

if (isset($_REQUEST['action']) && $_REQUEST['action'] == "edit") {
	$edit = true;
	$get = $models->get($_REQUEST['id']);
	if(!$get){
		header("location:".$base_url."/admin/".$module_name);
		die();
	}
}
?>


      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Models</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
					<a href="<?php echo $base_url; ?>/admin/models" class="btn btn-danger btn-primary">Cancel</a>
        </div>
      </div>

      <div>
	      <form action="/admin/models/action" method="post" novalidate enctype="multipart/form-data" id="form">
				 <fieldset class="border rounded-2 p-3 mb-4">
				    <legend><h5>Fill in the fields below:</h5></legend>

					  <div class="row">

						  <div class="col-md-12">

						    <div class="col-md-12">
					        <div class="form-floating mb-3">
					          <input name="name" type="text" class="form-control" id="model_name" placeholder="model_name" value="" required>
					          <label for="model_name">Name</label>
					        </div>	   			    	
						    </div>

						    <div class="col-md-12">
					        <div class="form-floating mb-3">
					          <select class="form-control" name='model_type' id="model_type" required>
					          	<option value="GPT-3">GPT-3</option>
					          	<option value="GPT-4">GPT-4</option>
					          	<option value="Text Davinci">Text Davinci</option>
					          </select>
					          <label for="model_type">Model Type</label>
					        </div>	   			    	
						    </div>

						  </div>							


					   </div>	    

				 </fieldset>
							         

<?php
require_once(__DIR__."/../../inc/default-form-footer.php");
require_once(__DIR__."/../../inc/footer.php");
?>