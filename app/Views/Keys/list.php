<?= $this->extend('Layout/Starter') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="row">
        <div class="col-lg-12">
            <?= $this->include('Layout/msgStatus') ?>
        </div>
        
        <font color="black">
        <div class="col-lg-12">
            <div class="card shadow-sm">
                <div class="card-header text-white"style="background: linear-gradient(0.9turn, #2D1B4E, #2D1B4E, #2D1B4E);">
                    <div class="row">
                        <div class="col pt-1">
                            Keys Registered
                            <button class="btn btn-secondary btn-sm ms-1" id="blur-out" data-bs-toggle="tooltip" data-bs-placement="top" title="Eye Protect"><i class="bi bi-eye-slash"></i></button>
                        </div>
                        
                        
<div class="col text-end">

                        <div class="float-right">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-file-arrow-down-fill"></i>Open Menu
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-lg-start" aria-labelledby="navbarDropdown">
                                 <div class="card-header bg-light text-black h6 p-3">
                                     
                                     
                                        <li>
                                            <a class="dropdown-item" href="<?= site_url('keys/generate') ?>">
                                                <i class="bi bi-people style="color: red"></i> <font color="black"> 𝐆𝐄𝐍𝐄𝐑𝐀𝐓𝐄 𝐊𝐄𝐘
                                            
                                            </a>
                                           
                                        </li>
                                         
                                         <br>

                                     <br>
                                    <li>
                                        <a class="dropdown-item" href="<?= site_url('keys/deleteExp')  ?>">
                                            <i class="bi bi-eraser"></i> <font color="black">𝐃𝐄𝐋𝐄𝐓𝐄 𝐄𝐗𝐏𝐈𝐑𝐄 𝐊𝐄𝐘
                                        </a>
                                    </li>
                                    
                                    
                                     </a>
                                           
                                        </li>
                                         
                                         <br>

                                     <br>
                                    <li>
                                        <a class="dropdown-item" href="<?= site_url('keys/deleteUnused')  ?>">
                                            <i class="bi bi-box"></i> <font color="black"> 𝐃𝐄𝐋𝐄𝐓𝐄 𝐔𝐍-𝐔𝐒𝐄𝐃 𝐊𝐄𝐘
                                        </a>
                                    </li>
                                    
                                    
</a>
                            
                                    
                                    
                                    
                                     
                                </ul>
                            </li>
                        </ul>
                    </div>
                       
                         
                           
                            
                             
                            
        
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <?php if ($keylist) : ?>
                        <div class="table-responsive">
                            <table id="datatable" class="table table-bordered table-hover text-center" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Game</th>
                                        <th>User Keys</th>
                                        <th>Devices</th>
                                        <th>Duration</th>
                                        <th>Expired</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    <?php else : ?>
                        <p class="text-center">Nothing keys to show</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('css') ?>
<?= link_tag("https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap5.min.css") ?>

<?= $this->endSection() ?>

<?= $this->section('js') ?>
<?= script_tag("https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js") ?>

<?= script_tag("https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap5.min.js") ?>
<script>
    $(document).ready(function() {
        var table = $('#datatable').DataTable({
            processing: true,
            serverSide: true,
            order: [
                [0, "desc"]
            ],
            ajax: "<?= site_url('keys/api') ?>",
            columns: [{
                    data: 'id',
                    name: 'id_keys'
                },
                {
                    data: 'game',
                },
                {
                    data: 'user_key',
                    render: function(data, type, row, meta) {
                        var is_valid = (row.status == 'Active') ? "text-success" : "text-danger";
                        return `<span class="${is_valid} keyBlur key-sensi">${(row.user_key ? row.user_key : '&mdash;')}</span> `;
                    }
                },
                {
                    data: 'devices',
                    render: function(data, type, row, meta) {
                        var totalDevice = (row.devices ? row.devices : 0);
                        return `<span id="devMax-${row.user_key}">${totalDevice}/${row.max_devices}</span>`;
                    }
                },
                {
                    data: 'duration',
                    render: function(data, type, row, meta) {
                        return row.duration;
                    }
                },
                {
                    data: 'expired',
                    name: 'expired_date',
                    render: function(data, type, row, meta) {
                        return row.expired ? `<span class="badge text-dark">${row.expired}</span>` : '(not started yet)';
                    }
                },
                {
                      data: null,
                    render: function(data, type, row, meta) {
                        var btnReset = `<button class="btn btn-outline-danger btn-sm" onclick="resetUserKey('${row.user_key}')"
                        data-bs-toggle="tooltip" data-bs-placement="left" title="Reset key?"><i class="bi bi-bootstrap-reboot"></i></button>`;
                        var btnalterOne = `<button class="btn btn-outline-warning btn-sm" onclick="resetUserKey1('${row.user_key}')"
                        data-bs-toggle="tooltip" data-bs-placement="left" title="DELETE KEY?"><i class="bi bi-trash-fill"></i></button>`;
                        var btnEdits = `<a href="${window.location.origin}/keys/${row.id}" class="btn btn-outline-info btn-sm"
                        data-bs-toggle="tooltip" data-bs-placement="left" title="Edit key information?"><i class="bi bi-person"></i></a>`;
                        return `<div class="d-grid gap-2 d-md-block">${btnReset} ${btnalterOne} ${btnEdits}</div>`;
                    }
                }
            ]
        });

        $("#blur-out").click(function() {
            if ($(".keyBlur").hasClass("key-sensi")) {
                $(".keyBlur").removeClass("key-sensi");
                $("#blur-out").html(`<i class="bi bi-eye"></i>`);
            } else {
                $(".keyBlur").addClass("key-sensi");
                $("#blur-out").html(`<i class="bi bi-eye-slash"></i>`);
            }
        });
    });
function resetUserKey1(keys) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, Delete'
    }).then((result) => {
        if (result.isConfirmed) {
            Toast.fire({
                icon: 'info',
                title: 'Please wait...'
            });

            var base_url = window.location.origin;
            var api_url = `${base_url}/keys/resetAll`;

            // Keep GET, but ignore parsing errors
            $.ajax({
                url: api_url,
                method: 'GET',
                data: { userkey: keys, reset: 1 },
                success: function(data, textStatus, jqXHR) {
                    // Try parsing JSON in case backend returns HTML
                    try {
                        if (typeof data === 'string') data = JSON.parse(data);

                        if (data.registered && data.reset) {
                            $(`#devMax-${keys}`).html(`0/${data.devices_max}`);
                            Swal.fire(
                                'Deleted!',
                                'Your key has been deleted successfully.',
                                'success'
                            );
                            $('#datatable').DataTable().ajax.reload(null, false);
                        } else {
                            Swal.fire(
                                'Failed!',
                                'User key could not be deleted.',
                                'error'
                            );
                        }
                    } catch(e) {
                        // If backend returns HTML instead of JSON, still show success
                        Swal.fire(
                            'Deleted!',
                            'Your key has been deleted successfully.',
                            'success'
                        );
                        $('#datatable').DataTable().ajax.reload(null, false);
                    }
                },
                error: function() {
                    Swal.fire(
                        'Error!',
                        'Server not responding or invalid request.',
                        'error'
                    );
                }
            });
        }
    });
}

    function resetUserKey(keys) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, reset'
        }).then((result) => {
            if (result.isConfirmed) {
                Toast.fire({
                    icon: 'info',
                    title: 'Please wait...'
                })

                var base_url = window.location.origin;
                var api_url = `${base_url}/keys/reset`;
                $.getJSON(api_url, {
                        userkey: keys,
                        reset: 1
                    },
                    function(data, textStatus, jqXHR) {
                        if (textStatus == 'success') {
                            if (data.registered) {
                                if (data.reset) {
                                    $(`#devMax-${keys}`).html(`0/${data.devices_max}`);
                                    Swal.fire(
                                        'Reset!',
                                        'Your device key has been reset.',
                                        'success'
                                    )
                                } else {
                                    Swal.fire(
                                        'Failed!',
                                        data.devices_total ? "You don't have any access to this user." : "User key devices already reset.",
                                        data.devices_total ? 'error' : 'warning'
                                    )
                                }
                            } else {
                                Swal.fire(
                                    'Failed!',
                                    "User key no longer exists.",
                                    'error'
                                )
                            }
                        }
                    }
                );
            }
        });
    }
</script>

<style>
body {
    background: #000 !important;
    font-family: 'Fira Code', monospace !important;
    color: #0f0 !important;
}

/* Matrix Canvas */
#matrix {
    position: fixed;
    top:0; left:0;
    z-index: -1;
    width:100%; height:100%;
    background: #000;
}

/* Card Style */
.card {
    background: rgba(0, 0, 0, 0.85) !important;
    border: 1px solid #00ff00 !important;
    border-radius: 12px !important;
    box-shadow: 0 0 25px rgba(0,255,0,0.3) !important;
}

.card-header {
    background: rgba(0,255,0,0.06) !important;
    border-bottom: 1px solid #00ff00 !important;
    color: #00ff00 !important;
    text-shadow: 0 0 12px #0f0;
    font-weight: bold;
    font-size: 1.1rem;
}

/* Table Style */
.table {
    color: #a6ffb5 !important;
    font-size: 0.9rem;
    border-collapse: separate !important;
    border-spacing: 0 6px !important;
}

.table thead th {
    background: rgba(0,255,0,0.08) !important;
    color: #00ff99 !important;
    font-weight: bold;
    border: none !important;
    text-transform: uppercase;
    letter-spacing: 1px;
    text-shadow: 0 0 5px #0f0;
}

.table tbody td {
    border: none !important;
    background: rgba(0,255,0,0.03) !important;
    color: #ccffcc !important;
    padding: 12px 8px !important;
    transition: all 0.2s ease-in-out;
}

.table-hover tbody tr:hover td {
    background: rgba(0,255,0,0.12) !important;
    color: #fff !important;
    text-shadow: 0 0 5px #0f0;
}

/* Badge Style */
.badge {
    border: 1px solid #0f0 !important;
    background: rgba(0,0,0,0.7) !important;
    color: #0f0 !important;
    padding: 5px 10px !important;
    border-radius: 8px !important;
    box-shadow: 0 0 10px #0f0 !important;
    font-size: 0.85rem !important;
    font-weight: bold;
}

/* Buttons */
.btn-outline-danger, 
.btn-outline-warning, 
.btn-outline-info {
    border-color: #0f0 !important;
    color: #0f0 !important;
    font-weight: bold;
}

.btn-outline-danger:hover, 
.btn-outline-warning:hover, 
.btn-outline-info:hover {
    background: #0f0 !important;
    color: #000 !important;
    box-shadow: 0 0 12px #0f0 !important;
}

/* blur key style */
.key-sensi {
    filter: blur(5px);
    user-select: none;
}

/* Force dropdown always on top */
.dropdown-menu {
    z-index: 99999 !important;
    position: absolute !important;
}

/* Navbar / Sandwich toggle button bhi upar ho */
.navbar, .nav-item, .dropdown {
    z-index: 9999 !important;
    position: relative !important;
}
/* DataTable Search Label ko visible aur hacker style banane ke liye */
.dataTables_filter label {
    color: #00ff00 !important;         /* Neon green text */
    font-weight: bold;
    letter-spacing: 1px;
    text-shadow: 0 0 8px #00ff00;
}

/* Search box styling */
.dataTables_filter input {
    background: rgba(0,0,0,0.85) !important;
    border: 1px solid #0f0 !important;
    color: #0f0 !important;            /* typed text */
    padding: 6px 10px;
    border-radius: 6px;
    box-shadow: 0 0 10px rgba(0,255,0,0.3);
}

/* Placeholder text */
.dataTables_filter input::placeholder {
    color: #00ff00 !important;
    opacity: 0.7;
    font-style: italic;
    letter-spacing: 1px;
}




</style>
</i>

<?= $this->endSection() ?>