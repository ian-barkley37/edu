<?php
$use_sortable = true;
$module_name = "models";
require_once(__DIR__."/../../inc/restrict.php");
require_once(__DIR__."/../../inc/includes.php");
require_once(__DIR__."/../../inc/header.php");
require_once(__DIR__."/../../helpers/render-header-module.php");
renderLanguageSection("<i class='bi bi-funnel fs-3'></i> Models", $module_name, "Add new model");
$get = $models->getList();
require_once(__DIR__."/../../helpers/message-session.php");
?>

      <div class="table-responsive">
        <table class="table table-striped border data-table align-middle">
          <thead>
            <tr>
              <th scope="col" style="width: 1%;"></th>
              <th scope="col">#</th>
              <th scope="col">Name</th>
              <th scope="col">Type</th>
              <th scope="col" class="text-end">Action</th>
            </tr>
          </thead>
           <tbody id="sortableTableBody" data-module="<?php echo $module_name; ?>">
            <?php foreach ($get as $show) {?>
             <tr data-id="<?php echo $show->model_id; ?>">
              <td class="handle" style="cursor: move;">&#9776;</td>

              <td><img width="45" src="<?php echo $base_url."/public_uploads/".$show->image; ?>"  onerror="this.src='https://placehold.co/150x150'"></td>
              <td><?php echo $show->model_name; ?></td>
              <td><?php echo $show->model_type; ?></td>   
              <td class="text-end">
                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal" data-module="<?php echo $module_name; ?>"  data-id="<?php echo $show->model_id; ?>"><i class="bi bi-trash-fill fs-6"></i></button>
              </td>
            </tr>
            <?php } ?>
          
          </tbody>
        </table>

      </div>    



<?php
require_once("../../inc/footer.php");
?>