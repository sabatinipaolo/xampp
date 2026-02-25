                <div class="d-flex align-items-right">
                    <div class="dropdown">
                        <button class="btn btn-outline-primary dropdown-toggle d-flex align-items-center" type="button"
                            id="dropdownUtente" data-bs-toggle="dropdown" aria-expanded="false">

                            <span id="userName"><?php echo $USER; ?></span>

                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownUtente">
                            <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profilo</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Impostazioni</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item text-danger" href="\pagina_logout.php"><i class="bi bi-box-arrow-right me-2"></i>Esci</a></li>
                        </ul>
                    </div>
                </div>