<a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button"
                                data-bs-toggle="dropdown">
                                <div class="user-avatar me-2"><?=substr($_SESSION['name'], 0, 1)?></div>
                                <span><?php echo ucfirst($_SESSION['name']); ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                               
                                <li>
                                    <hr class="dropdown-divider">
                                </li>                               
                                <li><a class="dropdown-item" href="index.php?logout"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
                                </li>
                            </ul>