<?php

$user = $_SESSION['user'] ?? [];
$permissions = $user['permissions'] ?? [];
// fallback in case it's missing

$requiredPermissions = [
    'dashboard_view', 'report_view', 'po_view', 'product_view', 'pos', 'user_view',
    'supplier_view', 'po_create', 'product_create', 'supplier_create', 'user_create',
    'supplier_edit', 'product_edit', 'po_edit', 'user_edit',
    'supplier_delete', 'product_delete', 'user_delete'
];


$hasAllPermissions = !array_diff($requiredPermissions, $permissions);
?>

<div class="dashboard_sidebar" id="dashboard_sidebar">
    <h3 class="dashboard_logo" id="dashboard_logo">IMS</h3>

    <div class="dashboard_sidebar_user">
       <?php if ($hasAllPermissions): ?>
        <img src="images/user/user2.jpeg" alt="User image." id="userImage">
    <?php endif; ?>
    <?php if (!$hasAllPermissions): ?>
    <p style="color:red;">Missing some permissions — image hidden.</p>
<?php endif; ?>

        <span><?= $user['first_name'] . ' ' . $user['last_name'] ?></span>
    </div>

    <div class="dashboard_sidebar_menus">
        <ul class="dashboard_menu_lists">
            <!-- Dashboard -->
            <li class="liMainMenu">
                <a href="./dashboard.php">
                    <i class="fa fa-dashboard"></i>
                    <span class="menuText">Dashboard</span>
                </a>
            </li>

            <!-- Reports -->
            <li class="liMainMenu">
                <a href="./report.php">
                    <i class="fa fa-file"></i>
                    <span class="menuText">Reports</span>
                </a>
            </li>

            <!-- Product -->
            <li class="liMainMenu">
                <a href="javascript:void(0);" class="showHideSubMenu">
                    <i class="fa fa-tag showHideSubMenu"></i>
                    <span class="menuText showHideSubMenu">Product</span>
                    <i class="fa fa-angle-left mainMenuIconArrow showHideSubMenu"></i>
                </a>
                <ul class="subMenus">
                    <li><a class="subMenuLink" href="./product-view.php"><i class="fa fa-circle-o"></i> View Product</a></li>
                    <li><a class="subMenuLink" href="./product-add.php"><i class="fa fa-circle-o"></i> Add Product</a></li>
                </ul>
            </li>

            <!-- Supplier -->
            <li class="liMainMenu">
                <a href="javascript:void(0);" class="showHideSubMenu">
                    <i class="fa fa-truck showHideSubMenu"></i>
                    <span class="menuText showHideSubMenu">Supplier</span>
                    <i class="fa fa-angle-left mainMenuIconArrow showHideSubMenu"></i>
                </a>
                <ul class="subMenus">
                    <li><a class="subMenuLink" href="./supplier-view.php"><i class="fa fa-circle-o"></i> View Supplier</a></li>
                    <li><a class="subMenuLink" href="./supplier-add.php"><i class="fa fa-circle-o"></i> Add Supplier</a></li>
                </ul>
            </li>

            <!-- Purchase Order -->
            <li class="liMainMenu">
                <a href="javascript:void(0);" class="showHideSubMenu">
                    <i class="fa fa-shopping-cart showHideSubMenu"></i>
                    <span class="menuText showHideSubMenu">Purchase Order</span>
                    <i class="fa fa-angle-left mainMenuIconArrow showHideSubMenu"></i>
                </a>
                <ul class="subMenus">
                    <li><a class="subMenuLink" href="./product-order.php"><i class="fa fa-circle-o"></i> Create Order</a></li>
                    <li><a class="subMenuLink" href="./view-order.php"><i class="fa fa-circle-o"></i> View Orders</a></li>
                </ul>
            </li>

            <!-- User (Admin Only) -->
            <li class="liMainMenu showHideSubMenu">
                <a href="javascript:void(0);" class="showHideSubMenu">
                    <i class="fa fa-user-plus showHideSubMenu"></i>
                    <span class="menuText showHideSubMenu">User</span>
                    <i class="fa fa-angle-left mainMenuIconArrow showHideSubMenu"></i>
                </a>
                <ul class="subMenus">
                    <li><a class="subMenuLink" href="./users-view.php"><i class="fa fa-circle-o"></i> View Users</a></li>
                    <li><a class="subMenuLink" href="./users-add.php"><i class="fa fa-circle-o"></i> Add User</a></li>
                </ul>
            </li>

            <!-- Schedule -->
            <li class="liMainMenu showHideSubMenu">
                <a href="javascript:void(0);" class="showHideSubMenu">
                    <i class="fa fa-calendar showHideSubMenu"></i>
                    <span class="menuText showHideSubMenu">Schedule</span>
                    <i class="fa fa-angle-left mainMenuIconArrow showHideSubMenu"></i>
                </a>
                <ul class="subMenus">
                    <li><a class="subMenuLink" href="./schedule-add.php"><i class="fa fa-circle-o"></i> Add</a></li>
                    <li><a class="subMenuLink" href="./requests-view.php"><i class="fa fa-circle-o"></i> View</a></li>
                </ul>
            </li>

        </ul>
    </div>
</div>

