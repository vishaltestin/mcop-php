
<? if($_SESSION["usertype"]=='admin'){?>

                
				
				<a href="dashboard.php" class="list-group-item list-group-item-action active">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </a>
				
				
				
				<a href="dashboard.php" class="list-group-item list-group-item-action active">
                    <i class="fas fa-tachometer-alt me-2"></i>Administrative View
                </a>
				
				
<?  } ?>		

<? if($_SESSION["usertype"]=='expert'){?>
		
			<a href="expert-view.php" class="list-group-item list-group-item-action active">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </a>
				
                <a href="expert-view.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-user-check me-2"></i>Expert View
                </a>
<?  } ?>		
<? if($_SESSION["usertype"]=='submitter'){?>
	<a href="index.php?logout" class="list-group-item list-group-item-action active">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </a>
				
				 <a href="index.php?logout" class="list-group-item list-group-item-action">
                    <i class="fas fa-user-check me-2"></i>Submission View
                </a>	
				
<?  } ?>			
<? if($_SESSION["usertype"]=='admin'){?>	
                <a href="user-management.php" class="list-group-item list-group-item-action">
                    <i class="fas fa-users me-2"></i>User Management
                </a>
<?  } ?>
                <a href="index.php?logout" class="list-group-item list-group-item-action">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a>