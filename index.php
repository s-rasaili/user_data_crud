<?php include('header.php')?>
<body>
    <div class="container-lg main-container p-4">
        <div class="row g-4">
            <!-- Left Column: Add User Form -->
            <div class="col-lg-3">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">Add User</h4>
                    </div>
                    <div class="card-body">
                        <form id="userForm">
                            <div class="form-group">
                                <label for="username" class="form-label">Name</label>
                                <input type="text" class="form-control" id="username" placeholder="Enter your name" required>
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" placeholder="Enter your email" required>
                            </div>

                            <button type="submit" class="btn btn-submit">Submit</button>
                        </form>

                        <div class="alert alert-success alert-response" id="response">
                            <div class="success-checkmark">
                                <div class="check-icon">
                                    <span class="icon-line line-tip"></span>
                                    <span class="icon-line line-long"></span>
                                    <div class="icon-circle"></div>
                                    <div class="icon-fix"></div>
                                </div>
                            </div>
                            <div class="success-message"></div>
                        </div>
                    </div>
                </div>
            </div>

<!-- Right Column: Users Table -->
<div class="col-lg-9">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">All Users</h4>
            <button class="btn btn-danger btn-sm" id="deleteSelected" style="display:none;">
                <i class="fas fa-trash"></i> Delete Selected (<span id="selectedCount">0</span>)
            </button>
        </div>
        <div class="card-body">
            <button class="btn btn-refresh" id="refreshBtn" onclick="loadUsers()">
                <span class="spinner-border spinner-border-sm me-2" id="refreshSpinner" style="display:none;" role="status" aria-hidden="true"></span>
                <i class="fas fa-sync-alt" id="refreshIcon"></i> Refresh Data
            </button>

            <div class="table-responsive">
                <table class="table table-hover" id="usersTable">
                    <thead>
                        <tr>
                            <th style="width: 40px;">
                                <input type="checkbox" id="selectAll" class="form-check-input">
                            </th>
                            <th>Serial Code</th>
                            <th class="sortable" data-sort-type="numeric">ID</th>
                            <th class="sortable">Name</th>
                            <th class="sortable">Email</th>
                            <th class="sortable" data-sort-type="date">Created At</th>
                            <th style="text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <tr>
                            <td colspan="7" class="no-data">Loading data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editForm">
                        <input type="hidden" id="editId">
                        <div class="mb-3">
                            <label for="editName" class="form-label">Name</label>
                            <input type="text" class="form-control" id="editName" required>
                        </div>
                        <div class="mb-3">
                            <label for="editEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="editEmail" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveEdit()">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this user?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" onclick="confirmDelete()">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
       let defaultSortColumn = {};
let deleteId = null;

$(document).ready(function() {
    // Add spinner styling
    $('<style>')
        .text(`
            .spinner-border-sm {
                width: 1rem;
                height: 1rem;
                border-width: 0.2em;
            }

            #refreshIcon {
                transition: transform 0.3s ease;
            }

            #refreshIcon.spin {
                animation: spin 1s linear infinite;
            }

            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }

            .btn-refresh:disabled {
                opacity: 0.65;
                cursor: not-allowed;
            }
        `)
        .appendTo('head');

    loadUsers();

    // Submit form
    $("#userForm").submit(function(e) {
        e.preventDefault();
        
        var formData = {
            name: $("#username").val(),
            email: $("#email").val()
        };
        
        $.post("save_user.php", formData, function(data, status) {
            if (status === "success") {
                $("#response").addClass("show");
                $(".success-checkmark").addClass("show");
                $(".success-message").html(data);
                $("#userForm")[0].reset();
                
                loadUsers();
                
                setTimeout(function() {
                    $("#response").removeClass("show");
                    $(".success-checkmark").removeClass("show");
                }, 5000);
            }
        }).fail(function() {
            alert("Error: Could not submit data");
        });
    });

    // Handle bulk delete button click
    $(document).on('click', '#deleteSelected', function() {
        let selectedIds = [];
        $('input.user-checkbox:checked').each(function() {
            selectedIds.push($(this).val());
        });

        if (selectedIds.length === 0) {
            alert('Please select at least one user to delete');
            return;
        }

        if (confirm('Are you sure you want to delete ' + selectedIds.length + ' selected user(s)?')) {
            $.ajax({
                url: 'bulk_delete_users.php',
                type: 'POST',
                data: { ids: selectedIds },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        loadUsers();
                        updateDeleteButton();
                    } else {
                        alert(response.message);
                    }
                },
                error: function() {
                    alert('Error deleting records');
                }
            });
        }
    });
});

// Load users
function loadUsers() {
    // Show spinner and disable button
    let refreshBtn = $('#refreshBtn');
    let refreshSpinner = $('#refreshSpinner');
    let refreshIcon = $('#refreshIcon');
    
    refreshSpinner.show();
    refreshIcon.addClass('spin');
    refreshBtn.prop('disabled', true);

    $.ajax({
        url: "get_users.php",
        type: "GET",
        dataType: "html",
        success: function(data) {
            $("#tableBody").html(data);
            initializeTableSort();
            attachActionListeners();
            updateDeleteButton();
            
            if (!defaultSortColumn.applied) {
                sortTableByColumn(2, "desc"); // Sort by ID (now column 2 due to checkbox)
                defaultSortColumn.applied = true;
            }
        },
        error: function() {
            $("#tableBody").html('<tr><td colspan="7" class="no-data">Error loading data</td></tr>');
        },
        complete: function() {
            // Hide spinner and enable button
            setTimeout(function() {
                refreshSpinner.hide();
                refreshIcon.removeClass('spin');
                refreshBtn.prop('disabled', false);
            }, 500); // Show spinner for at least 500ms
        }
    });
}

// Update delete button visibility and count
function updateDeleteButton() {
    $(document).off('change', '#selectAll').on('change', '#selectAll', function() {
        $('input.user-checkbox').prop('checked', this.checked);
        updateSelectedCount();
    });

    $(document).off('change', 'input.user-checkbox').on('change', 'input.user-checkbox', function() {
        let allChecked = $('input.user-checkbox:not(:checked)').length === 0;
        $('#selectAll').prop('checked', allChecked && $('input.user-checkbox').length > 0);
        updateSelectedCount();
    });
}

// Update selected count and button visibility
function updateSelectedCount() {
    let count = $('input.user-checkbox:checked').length;
    $('#selectedCount').text(count);
    
    if (count > 0) {
        $('#deleteSelected').show();
    } else {
        $('#deleteSelected').hide();
    }
}

// Attach edit and delete listeners
function attachActionListeners() {
    $(document).off("click", ".btn-edit").on("click", ".btn-edit", function() {
        let id = $(this).data("id");
        let name = $(this).data("name");
        let email = $(this).data("email");
        
        $("#editId").val(id);
        $("#editName").val(name);
        $("#editEmail").val(email);
        
        let editModal = new bootstrap.Modal(document.getElementById('editModal'));
        editModal.show();
    });

    $(document).off("click", ".btn-delete").on("click", ".btn-delete", function() {
        deleteId = $(this).data("id");
        let deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    });
}

// Save edited user
function saveEdit() {
    let id = $("#editId").val();
    let name = $("#editName").val();
    let email = $("#editEmail").val();

    if (!name || !email) {
        alert("Please fill in all fields");
        return;
    }

    $.ajax({
        url: "update_user.php",
        type: "POST",
        data: {
            id: id,
            name: name,
            email: email
        },
        success: function(data) {
            bootstrap.Modal.getInstance(document.getElementById('editModal')).hide();
            loadUsers();
        },
        error: function() {
            alert("Error updating user");
        }
    });
}

// Confirm delete
function confirmDelete() {
    $.ajax({
        url: "delete_user.php",
        type: "POST",
        data: { id: deleteId },
        success: function(data) {
            bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
            loadUsers();
        },
        error: function() {
            alert("Error deleting user");
        }
    });
}

// Initialize sorting
function initializeTableSort() {
    $(document).off("click", "table th.sortable").on("click", "table th.sortable", function() {
        let columnIndex = $(this).index();
        
        // Skip if clicking on Actions column (now index 6)
        if (columnIndex === 6) {
            return;
        }
        
        let currentDir = $(this).hasClass("sort-desc") ? "asc" : "desc";
        sortTableByColumn(columnIndex, currentDir);
    });
}

// Sort table
function sortTableByColumn(columnIndex, direction) {
    let table = $("#usersTable");
    
    // Prevent sorting the Actions column
    if (columnIndex === 6) {
        return;
    }
    
    let rows = table.find("tbody tr").toArray();
    let sortType = table.find("th").eq(columnIndex).data("sort-type") || "text";

    rows.sort(function(a, b) {
        let aVal = $(a).find("td").eq(columnIndex).text().trim();
        let bVal = $(b).find("td").eq(columnIndex).text().trim();

        if (sortType === "numeric") {
            // Numeric sort
            let aNum = parseFloat(aVal) || 0;
            let bNum = parseFloat(bVal) || 0;
            return direction === "asc" ? aNum - bNum : bNum - aNum;
        } else if (sortType === "date") {
            // Date sort
            let aDate = new Date(aVal);
            let bDate = new Date(bVal);
            return direction === "asc" ? aDate - bDate : bDate - aDate;
        } else {
            // Text sort
            if (direction === "asc") {
                return aVal.localeCompare(bVal);
            } else {
                return bVal.localeCompare(aVal);
            }
        }
    });

    let tbody = table.find("tbody");
    rows.forEach(function(row) {
        tbody.append(row);
    });

    table.find("th").removeClass("sort-asc sort-desc");
    table.find("th").eq(columnIndex).addClass("sort-" + direction);
}

    </script>
</body>
</html>
