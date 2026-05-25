<?php $__env->startSection('css'); ?>
    <link rel="stylesheet" href="//cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('admin.common.flash_message', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>

<div class="row">
    <div class="col-sm-12">
       <section class="panel">
            <header class="panel-heading">
            <?php echo e($_panel); ?>

            </header>
            <div class="panel-body">
                <div class="btn-group">
                    
                    <a href="<?php echo e(route($_base_route.'.create')); ?>" class="btn btn-success btn-md"><i class="fa fa-plus"> Create Committee</i></a>
                    <!-- Button to Open x-editable Modal -->
                    <button class="btn btn-success btn-md" id="openCommitteeModalButton" style="margin-left:1rem;">Add Committee Name</button>

                </div>
                <table class="table table-bordered table-striped" id="executiveTable">
                    <thead>
                        <tr role="row">
                            <th >#</th>
                            <th style="width: 150px">Image</th>
                            <th >Name</th>
                            <th >Post</th>
                            <th >Contact</th>
                            <th >Email</th>
                            <th >Action</th>
                        </tr>
                    </thead>
                 
                        <tbody role="alert" aria-live="polite" aria-relevant="all">
                               <?php $__currentLoopData = $committee; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $com): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($com->id); ?></td>
                                <td>
                                    <img src="<?php echo e(asset('image/committee/'.$com->image)); ?>" alt="" style="width:50px; height:50px">
                                </td>
                                <td><?php echo e($com->name); ?></td>
                                <td><?php echo e($com->post); ?></td>
                                <td><?php echo e($com->contact); ?></td>
                                <td><?php echo e($com->email); ?></td>
                                <td>
                                    <div class="btn-group">
                                        <a href="<?php echo e(route($_base_route.'.edit',$com->id)); ?>" class="btn btn-warning btn-xs"><i class="fa fa-pencil"></i></a>
                                        <a href="<?php echo e(route($_base_route.'.delete',$com->id)); ?>" class="btn btn-danger btn-xs" onclick="return confirm('Are you sure you want to delete?')"><i class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    
                </table>
          </div>
       </section>
    </div>
</div>

<!-- Custom Modal for Editing and Adding Committees -->
<div class="modal fade" id="committeeModal" tabindex="-1" role="dialog" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modalTitle">Committee Lists</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <ul id="committeeListInModal">
                    
                </ul>
                <input type="text" id="newCommitteeName" placeholder="New Committee Name" required>
                <input type="hidden" id="committeeId" name="committeeId" value=""> <!-- Hidden input for committeeId -->
                <button class="btn btn-primary" id="addCommitteeInModalButton">Add Committee Name</button>
                <button type="button" class="btn btn-secondary" id="switchToAddButton">
                    Switch to Add
                </button>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script src="//cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" ></script>
    <script>
        $(document).ready( function () {
            $('#executiveTable').DataTable();
        } );
    </script>
        <!-- Add these links in your Blade view -->
<script>
    $(document).ready(function () {
        // Function to fetch and render committees in modal
        function fetchCommitteesInModal() {
            $.ajax({
                url: '<?php echo e(route('admin.committee-name')); ?>',
                method: 'GET',
                success: function (response) {
                    // console.log(response);
                    // renderCommitteesInModal(response.committees);
                    if (response && response.committee && Array.isArray(response.committee)) {
                        renderCommitteesInModal(response.committee);
                    }
                    else
                    {
                        console.error('committee data is missing or not an array in the response:', response);
                    }
                },
            });
        }

        // Function to render committees in modal
        function renderCommitteesInModal(committees) {
            const committeeListInModal = $('#committeeListInModal');
            committeeListInModal.empty();

            committees.forEach(function (committee) {
                const listItem = $('<li data-id="' + committee.id + '">');
                listItem.text(committee.committee_name);

                // Add an "Edit" button next to each committee
                const editIcon = $('<i class="fa fa-pencil edit-icon"></i>'); // Assuming you're using Font Awesome
                editIcon.click(function () {
                    openModal('Edit Committee', committee.id, committee.committee_name);
                });

                listItem.append(editIcon);
                committeeListInModal.append(listItem);
                    });
        }
        // Function to open the modal
        function openModal(title, committeeId = null, committeeName = '') {
            $('#modalTitle').text(title);
            $('#newCommitteeName').val(committeeName);  // Update to use 'newCommitteeName'
            $('#committeeId').val(committeeId);
            // $('#committeeModal').modal('show');

            // Change the text of the button based on the action
            if (committeeId) {
                // Editing an existing committee
                $('#addCommitteeInModalButton').text('Update Committee');
            } else {
                // Adding a new committee
                $('#addCommitteeInModalButton').text('Add Committee');
            }

            $('#committeeModal').modal('show');

            }

        // Function to close the modal
        function closeCommitteeModal() {
            $('#committeeModal').modal('hide');
            $('#committeeName').val('');
            $('#committeeModal').data('id', null);
        }

        // Open modal when "Open Committee Modal" button is clicked
        $('#openCommitteeModalButton').on('click', function () {
            fetchCommitteesInModal();
           openModal('Add Committee');
        });

        $('#switchToAddButton').on('click', function () {
            openModal('Add Committee'); // Open the modal for adding
        });

        // Save or update committee when "Add Committee" button is clicked in modal
        $('#addCommitteeInModalButton').on('click', function (e) {
            e.preventDefault(); // Prevent the default form submission
            const newCommitteeName = $('#newCommitteeName').val();

            const committeeId = $('#committeeId').val();



            if (committeeId) {
                // Update existing committee
                $.ajax({
                    url: '<?php echo e(route('admin.committee-name.update', ['committee' => ':committeeId'])); ?>'.replace(':committeeId', committeeId),
                    method: 'POST',
                    data: {
                        _token: '<?php echo e(csrf_token()); ?>',
                        committee_id: committeeId,
                        committee_name: newCommitteeName
                    },
                    success: function (response) {
                        fetchCommitteesInModal();
                        closeCommitteeModal();
                    },
                });
            } else {
                // Add new committee
                $.ajax({
                    url: '<?php echo e(route('admin.committee-name.store')); ?>',
                    // _token: '<?php echo e(csrf_token()); ?>',
                    method: 'POST',
                    data: {
                        _token: '<?php echo e(csrf_token()); ?>',
                        committee_name: newCommitteeName
                    },
                    success: function (response) {

                        fetchCommitteesInModal();
                        $('#newCommitteeName').val('');
                    },
                });
            }
        });

        // Fetch and render committees in modal on page load
        fetchCommitteesInModal();
    });
</script>



<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), array('__data', '__path')))->render(); ?>