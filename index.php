<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Dynamic Resume - <?php echo htmlspecialchars($user_name ?? 'Portfolio'); ?></title>
        <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico" />
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Saira+Extra+Condensed:500,700" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Muli:400,400i,800,800i" rel="stylesheet" type="text/css" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />
        <style>
            .admin-actions {
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 1000;
            }
            .edit-btn {
                background: rgba(0,0,0,0.7);
                color: white;
                border: none;
                padding: 5px 10px;
                border-radius: 3px;
                font-size: 12px;
                cursor: pointer;
                margin-left: 10px;
            }
            .edit-btn:hover {
                background: rgba(0,0,0,0.9);
            }
            .admin-modal {
                display: none;
                position: fixed;
                z-index: 10000;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0,0,0,0.5);
            }
            .admin-modal-content {
                background-color: white;
                margin: 5% auto;
                padding: 20px;
                border-radius: 5px;
                width: 80%;
                max-width: 600px;
                max-height: 80%;
                overflow-y: auto;
            }
        </style>
    </head>
    <body id="page-top">
        <!-- Admin Actions (only visible when logged in) -->
        <?php if($isLoggedIn): ?>
        <div class="admin-actions">
            <div class="btn-group">
                <a href="logout.php" class="btn btn-danger btn-sm">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
        <?php endif; ?>

        <!-- Navigation-->
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top" id="sideNav">
            <a class="navbar-brand js-scroll-trigger" href="#page-top">
                <span class="d-block d-lg-none"><?php echo htmlspecialchars($user_name ?? 'Your Name'); ?></span>
                <span class="d-none d-lg-block">
                    <img class="img-fluid img-profile rounded-circle mx-auto mb-2" src="assets/img/profile.png" alt="Profile Picture" />
                </span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link js-scroll-trigger" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link js-scroll-trigger" href="#experience">Experience</a></li>
                    <li class="nav-item"><a class="nav-link js-scroll-trigger" href="#education">Education</a></li>
                    <li class="nav-item"><a class="nav-link js-scroll-trigger" href="#skills">Skills</a></li>
                    <li class="nav-item"><a class="nav-link js-scroll-trigger" href="#interests">Interests</a></li>
                    <li class="nav-item"><a class="nav-link js-scroll-trigger" href="#projects">Projects & Certifications</a></li>
                    <?php if(!$isLoggedIn): ?>
                    <li class="nav-item"><a class="nav-link js-scroll-trigger" href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>
        
        <!-- Page Content-->
        <div class="container-fluid p-0">
            <!-- About Section-->
            <section class="resume-section" id="about">
                <div class="resume-section-content">
                    <?php
                    // Fetch about data from database
                    $about_query = "SELECT * FROM about WHERE id = 1";
                    $about_result = $conn->query($about_query);
                    $about = $about_result->fetch_assoc() ?? [
                        'first_name' => 'Clarence',
                        'last_name' => 'Taylor',
                        'title' => 'Web Developer',
                        'address' => '3542 Berry Street · Cheyenne Wells, CO 80810',
                        'phone' => '(317) 585-8468',
                        'email' => 'name@email.com',
                        'description' => 'I am developing strong skills in modern web technologies while applying adaptive methodologies to enhance project outcomes. By embracing iterative learning and collaborative problem-solving, I aim to build user-focused digital solutions that evolve with real-world needs and emerging industry trends.',
                        'linkedin' => '#',
                        'github' => '#',
                        'twitter' => '#',
                        'facebook' => '#'
                    ];
                    ?>
                    <h1 class="mb-0">
                        <?php echo htmlspecialchars($about['first_name']); ?>
                        <span class="text-primary"><?php echo htmlspecialchars($about['last_name']); ?></span>
                    </h1>
                    <div class="subheading mb-5">
                        <?php echo htmlspecialchars($about['address']); ?> · 
                        <?php echo htmlspecialchars($about['phone']); ?> ·
                        <a href="mailto:<?php echo htmlspecialchars($about['email']); ?>">
                            <?php echo htmlspecialchars($about['email']); ?>
                        </a>
                    </div>
                    <p class="lead mb-5"><?php echo htmlspecialchars($about['description']); ?></p>
                    <div class="social-icons">
                        <a class="social-icon" href="<?php echo htmlspecialchars($about['linkedin']); ?>">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a class="social-icon" href="<?php echo htmlspecialchars($about['github']); ?>">
                            <i class="fab fa-github"></i>
                        </a>
                        <a class="social-icon" href="<?php echo htmlspecialchars($about['twitter']); ?>">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a class="social-icon" href="<?php echo htmlspecialchars($about['facebook']); ?>">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                    </div>
                    <?php if($isLoggedIn): ?>
                    <button class="edit-btn" onclick="openEditModal('about', <?php echo htmlspecialchars(json_encode($about)); ?>)">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                    <?php endif; ?>
                </div>
            </section>
            <hr class="m-0" />
            
            <!-- Experience Section-->
            <section class="resume-section" id="experience">
                <div class="resume-section-content">
                    <h2 class="mb-5">Experience</h2>
                    <?php
                    $experience_query = "SELECT * FROM experience ORDER BY start_date DESC";
                    $experience_result = $conn->query($experience_query);
                    
                    if($experience_result->num_rows > 0):
                        while($exp = $experience_result->fetch_assoc()):
                    ?>
                    <div class="d-flex flex-column flex-md-row justify-content-between mb-5">
                        <div class="flex-grow-1">
                            <h3 class="mb-0"><?php echo htmlspecialchars($exp['job_title']); ?></h3>
                            <div class="subheading mb-3"><?php echo htmlspecialchars($exp['company']); ?></div>
                            <p><?php echo htmlspecialchars($exp['description']); ?></p>
                        </div>
                        <div class="flex-shrink-0">
                            <span class="text-primary">
                                <?php echo date('F Y', strtotime($exp['start_date'])); ?> - 
                                <?php echo $exp['end_date'] ? date('F Y', strtotime($exp['end_date'])) : 'Present'; ?>
                            </span>
                        </div>
                        <?php if($isLoggedIn): ?>
                        <button class="edit-btn" onclick="openEditModal('experience', <?php echo htmlspecialchars(json_encode($exp)); ?>)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <?php endif; ?>
                    </div>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <!-- Default experience entries -->
                    <div class="d-flex flex-column flex-md-row justify-content-between mb-5">
                        <div class="flex-grow-1">
                            <h3 class="mb-0">Senior Web Developer</h3>
                            <div class="subheading mb-3">Intelitec Solutions</div>
                            <p>Bring to the table win-win survival strategies to ensure proactive domination. At the end of the day, going forward, a new normal that has evolved from generation X is on the runway heading towards a streamlined cloud solution.</p>
                        </div>
                        <div class="flex-shrink-0"><span class="text-primary">March 2013 - Present</span></div>
                    </div>
                    <div class="d-flex flex-column flex-md-row justify-content-between mb-5">
                        <div class="flex-grow-1">
                            <h3 class="mb-0">Web Developer</h3>
                            <div class="subheading mb-3">Intelitec Solutions</div>
                            <p>Capitalize on low hanging fruit to identify a ballpark value added activity to beta test. Override the digital divide with additional clickthroughs from DevOps.</p>
                        </div>
                        <div class="flex-shrink-0"><span class="text-primary">December 2011 - March 2013</span></div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($isLoggedIn): ?>
                    <button class="btn btn-primary mt-3" onclick="openAddModal('experience')">
                        <i class="fas fa-plus"></i> Add Experience
                    </button>
                    <?php endif; ?>
                </div>
            </section>
            <hr class="m-0" />
            
            <!-- Education Section-->
            <section class="resume-section" id="education">
                <div class="resume-section-content">
                    <h2 class="mb-5">Education</h2>
                    <?php
                    $education_query = "SELECT * FROM education ORDER BY year DESC";
                    $education_result = $conn->query($education_query);
                    
                    if($education_result->num_rows > 0):
                        while($edu = $education_result->fetch_assoc()):
                    ?>
                    <div class="d-flex flex-column flex-md-row justify-content-between mb-5">
                        <div class="flex-grow-1">
                            <h3 class="mb-0"><?php echo htmlspecialchars($edu['institution']); ?></h3>
                            <div class="subheading mb-3"><?php echo htmlspecialchars($edu['degree']); ?></div>
                            <div><?php echo htmlspecialchars($edu['field_of_study']); ?></div>
                            <p>GPA: <?php echo htmlspecialchars($edu['gpa']); ?></p>
                        </div>
                        <div class="flex-shrink-0">
                            <span class="text-primary">
                                <?php echo htmlspecialchars($edu['year']); ?>
                            </span>
                        </div>
                        <?php if($isLoggedIn): ?>
                        <button class="edit-btn" onclick="openEditModal('education', <?php echo htmlspecialchars(json_encode($edu)); ?>)">
                            <i class="fas fa-edit"></i>
                        </button>
                        <?php endif; ?>
                    </div>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <!-- Default education entries -->
                    <div class="d-flex flex-column flex-md-row justify-content-between mb-5">
                        <div class="flex-grow-1">
                            <h3 class="mb-0">University of Colorado Boulder</h3>
                            <div class="subheading mb-3">Bachelor of Science</div>
                            <div>Computer Science - Web Development Track</div>
                            <p>GPA: 3.23</p>
                        </div>
                        <div class="flex-shrink-0"><span class="text-primary">August 2006 - May 2010</span></div>
                    </div>
                    <div class="d-flex flex-column flex-md-row justify-content-between">
                        <div class="flex-grow-1">
                            <h3 class="mb-0">James Buchanan High School</h3>
                            <div class="subheading mb-3">Technology Magnet Program</div>
                            <p>GPA: 3.56</p>
                        </div>
                        <div class="flex-shrink-0"><span class="text-primary">August 2002 - May 2006</span></div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($isLoggedIn): ?>
                    <button class="btn btn-primary mt-3" onclick="openAddModal('education')">
                        <i class="fas fa-plus"></i> Add Education
                    </button>
                    <?php endif; ?>
                </div>
            </section>
            <hr class="m-0" />
            
            <!-- Skills Section-->
            <section class="resume-section" id="skills">
                <div class="resume-section-content">
                    <h2 class="mb-5">Skills</h2>
                    <div class="subheading mb-3">Programming Languages & Tools</div>
                    <?php
                    $skills_query = "SELECT * FROM skills ORDER BY category, skill_name";
                    $skills_result = $conn->query($skills_query);
                    
                    if($skills_result->num_rows > 0):
                        $skills_by_category = [];
                        while($skill = $skills_result->fetch_assoc()):
                            if(!isset($skills_by_category[$skill['category']])) {
                                $skills_by_category[$skill['category']] = [];
                            }
                            $skills_by_category[$skill['category']][] = $skill;
                        endwhile;
                    ?>
                    <ul class="list-inline dev-icons">
                        <?php foreach($skills_by_category as $category => $skills): ?>
                            <h5 class="mt-3"><?php echo htmlspecialchars($category); ?></h5>
                            <?php foreach($skills as $skill): ?>
                            <li class="list-inline-item" title="<?php echo htmlspecialchars($skill['skill_name']); ?>">
                                <i class="<?php echo htmlspecialchars($skill['icon_class']); ?>"></i>
                                <?php if($isLoggedIn): ?>
                                <button class="edit-btn-sm" onclick="openEditModal('skill', <?php echo htmlspecialchars(json_encode($skill)); ?>)">
                                    <i class="fas fa-edit fa-xs"></i>
                                </button>
                                <?php endif; ?>
                            </li>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </ul>
                    <?php else: ?>
                    <!-- Default skills -->
                    <ul class="list-inline dev-icons">
                        <li class="list-inline-item"><i class="fab fa-html5"></i></li>
                        <li class="list-inline-item"><i class="fab fa-css3-alt"></i></li>
                        <li class="list-inline-item"><i class="fab fa-js-square"></i></li>
                        <li class="list-inline-item"><i class="fab fa-angular"></i></li>
                        <li class="list-inline-item"><i class="fab fa-react"></i></li>
                        <li class="list-inline-item"><i class="fab fa-node-js"></i></li>
                        <li class="list-inline-item"><i class="fab fa-sass"></i></li>
                        <li class="list-inline-item"><i class="fab fa-less"></i></li>
                        <li class="list-inline-item"><i class="fab fa-wordpress"></i></li>
                        <li class="list-inline-item"><i class="fab fa-npm"></i></li>
                    </ul>
                    <?php endif; ?>
                    
                    <div class="subheading mb-3">Workflow</div>
                    <?php
                    $workflow_query = "SELECT * FROM workflow ORDER BY display_order";
                    $workflow_result = $conn->query($workflow_query);
                    ?>
                    <ul class="fa-ul mb-0">
                        <?php if($workflow_result->num_rows > 0):
                            while($work = $workflow_result->fetch_assoc()):
                        ?>
                        <li>
                            <span class="fa-li"><i class="fas fa-check"></i></span>
                            <?php echo htmlspecialchars($work['item']); ?>
                            <?php if($isLoggedIn): ?>
                            <button class="edit-btn-sm" onclick="openEditModal('workflow', <?php echo htmlspecialchars(json_encode($work)); ?>)">
                                <i class="fas fa-edit fa-xs"></i>
                            </button>
                            <?php endif; ?>
                        </li>
                        <?php 
                            endwhile;
                        else:
                        ?>
                        <!-- Default workflow -->
                        <li>
                            <span class="fa-li"><i class="fas fa-check"></i></span>
                            Mobile-First, Responsive Design
                        </li>
                        <li>
                            <span class="fa-li"><i class="fas fa-check"></i></span>
                            Cross Browser Testing & Debugging
                        </li>
                        <li>
                            <span class="fa-li"><i class="fas fa-check"></i></span>
                            Cross Functional Teams
                        </li>
                        <li>
                            <span class="fa-li"><i class="fas fa-check"></i></span>
                            Agile Development & Scrum
                        </li>
                        <?php endif; ?>
                    </ul>
                    
                    <?php if($isLoggedIn): ?>
                    <div class="mt-4">
                        <button class="btn btn-primary me-2" onclick="openAddModal('skill')">
                            <i class="fas fa-plus"></i> Add Skill
                        </button>
                        <button class="btn btn-primary" onclick="openAddModal('workflow')">
                            <i class="fas fa-plus"></i> Add Workflow Item
                        </button>
                    </div>
                    <?php endif; ?>
                </div>
            </section>
            <hr class="m-0" />
            
            <!-- Interests Section-->
            <section class="resume-section" id="interests">
                <div class="resume-section-content">
                    <h2 class="mb-5">Interests</h2>
                    <?php
                    $interests_query = "SELECT * FROM interests WHERE id = 1";
                    $interests_result = $conn->query($interests_query);
                    $interests = $interests_result->fetch_assoc() ?? [
                        'content' => 'Apart from being a web developer, I enjoy most of my time being outdoors. In the winter, I am an avid skier and novice ice climber. During the warmer months here in Colorado, I enjoy mountain biking, free climbing, and kayaking.<br><br>When forced indoors, I follow a number of sci-fi and fantasy genre movies and television shows, I am an aspiring chef, and I spend a large amount of my free time exploring the latest technology advancements in the front-end web development world.'
                    ];
                    ?>
                    <p><?php echo $interests['content']; ?></p>
                    <?php if($isLoggedIn): ?>
                    <button class="edit-btn" onclick="openEditModal('interests', <?php echo htmlspecialchars(json_encode($interests)); ?>)">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                    <?php endif; ?>
                </div>
            </section>
            <hr class="m-0" />
            
            <!-- Awards Section-->
            <section class="resume-section" id="projects">
                <div class="resume-section-content">
                    <h2 class="mb-5">Projects & Certifications</h2>
                    <?php
                    $awards_query = "SELECT * FROM awards ORDER BY year DESC";
                    $awards_result = $conn->query($awards_query);
                    ?>
                    <ul class="fa-ul mb-0">
                        <?php if($awards_result->num_rows > 0):
                            while($award = $awards_result->fetch_assoc()):
                        ?>
                        <li>
                            <span class="fa-li"><i class="fas fa-trophy text-warning"></i></span>
                            <?php echo htmlspecialchars($award['title']); ?>
                            <?php if($award['year']): ?>
                            <small class="text-muted">(<?php echo htmlspecialchars($award['year']); ?>)</small>
                            <?php endif; ?>
                            <?php if($isLoggedIn): ?>
                            <button class="edit-btn-sm" onclick="openEditModal('award', <?php echo htmlspecialchars(json_encode($award)); ?>)">
                                <i class="fas fa-edit fa-xs"></i>
                            </button>
                            <?php endif; ?>
                        </li>
                        <?php 
                            endwhile;
                        else:
                        ?>
                        <!-- Default awards -->
                        <li>
                            <span class="fa-li"><i class="fas fa-trophy text-warning"></i></span>
                            Google Analytics Certified Developer
                        </li>
                        <li>
                            <span class="fa-li"><i class="fas fa-trophy text-warning"></i></span>
                            Mobile Web Specialist - Google Certification
                        </li>
                        <li>
                            <span class="fa-li"><i class="fas fa-trophy text-warning"></i></span>
                            1<sup>st</sup> Place - University of Colorado Boulder - Emerging Tech Competition 2009
                        </li>
                        <li>
                            <span class="fa-li"><i class="fas fa-trophy text-warning"></i></span>
                            1<sup>st</sup> Place - University of Colorado Boulder - Adobe Creative Jam 2008 (UI Design Category)
                        </li>
                        <li>
                            <span class="fa-li"><i class="fas fa-trophy text-warning"></i></span>
                            2<sup>nd</sup> Place - University of Colorado Boulder - Emerging Tech Competition 2008
                        </li>
                        <?php endif; ?>
                    </ul>
                    
                    <?php if($isLoggedIn): ?>
                    <button class="btn btn-primary mt-3" onclick="openAddModal('award')">
                        <i class="fas fa-plus"></i> Add Project or Certification
                    </button>
                    <?php endif; ?>
                </div>
            </section>
        </div>

        <!-- Edit Modal -->
        <div id="editModal" class="admin-modal">
            <div class="admin-modal-content">
                <h3 id="modalTitle">Edit Item</h3>
                <form id="editForm">
                    <div id="modalFormFields"></div>
                    <input type="hidden" id="editType" name="type">
                    <input type="hidden" id="editId" name="id">
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                        <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                        <button type="button" id="deleteBtn" class="btn btn-danger" style="display:none;" onclick="deleteItem()">Delete</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <!-- Custom JS for admin features -->
        <script>
            let currentType = '';
            let currentId = '';
            
            function openEditModal(type, data) {
                currentType = type;
                currentId = data.id || 1;
                if (type === 'award') {
                    document.getElementById('modalTitle').textContent = 'Edit Project/Certification';
                } else {
                    document.getElementById('modalTitle').textContent = 'Edit ' + type.charAt(0).toUpperCase() + type.slice(1);
                }
                document.getElementById('editType').value = type;
                document.getElementById('editId').value = currentId;
                
                let formFields = '';
                
                switch(type) {
                    case 'about':
                        formFields = `
                            <div class="mb-3">
                                <label>First Name</label>
                                <input type="text" class="form-control" name="first_name" value="${data.first_name || ''}" required>
                            </div>
                            <div class="mb-3">
                                <label>Last Name</label>
                                <input type="text" class="form-control" name="last_name" value="${data.last_name || ''}" required>
                            </div>
                            <div class="mb-3">
                                <label>Title/Position</label>
                                <input type="text" class="form-control" name="title" value="${data.title || ''}">
                            </div>
                            <div class="mb-3">
                                <label>Address</label>
                                <input type="text" class="form-control" name="address" value="${data.address || ''}">
                            </div>
                            <div class="mb-3">
                                <label>Phone</label>
                                <input type="text" class="form-control" name="phone" value="${data.phone || ''}">
                            </div>
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" class="form-control" name="email" value="${data.email || ''}">
                            </div>
                            <div class="mb-3">
                                <label>Description</label>
                                <textarea class="form-control" name="description" rows="4">${data.description || ''}</textarea>
                            </div>
                        `;
                        break;
                        
                    case 'experience':
                        formFields = `
                            <div class="mb-3">
                                <label>Job Title</label>
                                <input type="text" class="form-control" name="job_title" value="${data.job_title || ''}" required>
                            </div>
                            <div class="mb-3">
                                <label>Company</label>
                                <input type="text" class="form-control" name="company" value="${data.company || ''}" required>
                            </div>
                            <div class="mb-3">
                                <label>Description</label>
                                <textarea class="form-control" name="description" rows="4">${data.description || ''}</textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>Start Date</label>
                                    <input type="date" class="form-control" name="start_date" value="${data.start_date || ''}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>End Date (leave empty for present)</label>
                                    <input type="date" class="form-control" name="end_date" value="${data.end_date || ''}">
                                </div>
                            </div>
                        `;
                        document.getElementById('deleteBtn').style.display = 'block';
                        break;
                        
                    case 'education':
                        formFields = `
                            <div class="mb-3">
                                <label>Institution</label>
                                <input type="text" class="form-control" name="institution" value="${data.institution || ''}" required>
                            </div>
                            <div class="mb-3">
                                <label>Degree</label>
                                <input type="text" class="form-control" name="degree" value="${data.degree || ''}">
                            </div>
                            <div class="mb-3">
                                <label>Field of Study</label>
                                <input type="text" class="form-control" name="field_of_study" value="${data.field_of_study || ''}">
                            </div>
                            <div class="mb-3">
                                <label>GPA</label>
                                <input type="text" class="form-control" name="gpa" value="${data.gpa || ''}">
                            </div>
                            <div class="mb-3">
                                <label>Year</label>
                                <input type="text" class="form-control" name="year" value="${data.year || ''}">
                            </div>
                        `;
                        document.getElementById('deleteBtn').style.display = 'block';
                        break;
                        
                    case 'skill':
                        formFields = `
                            <div class="mb-3">
                                <label>Skill Name</label>
                                <input type="text" class="form-control" name="skill_name" value="${data.skill_name || ''}" required>
                            </div>
                            <div class="mb-3">
                                <label>Icon Class (FontAwesome)</label>
                                <input type="text" class="form-control" name="icon_class" value="${data.icon_class || 'fab fa-html5'}" placeholder="fab fa-html5">
                            </div>
                            <div class="mb-3">
                                <label>Category</label>
                                <input type="text" class="form-control" name="category" value="${data.category || 'Programming'}" required>
                            </div>
                        `;
                        document.getElementById('deleteBtn').style.display = 'block';
                        break;
                        
                    case 'interests':
                        formFields = `
                            <div class="mb-3">
                                <label>Interests Content</label>
                                <textarea class="form-control" name="content" rows="6">${data.content || ''}</textarea>
                            </div>
                        `;
                        break;
                        
                    case 'award':
                        formFields = `
                            <div class="mb-3">
                                <label>Project/Certification Title</label>
                                <input type="text" class="form-control" name="title" value="${data.title || ''}" required>
                            </div>
                            <div class="mb-3">
                                <label>Year</label>
                                <input type="text" class="form-control" name="year" value="${data.year || ''}">
                            </div>
                        `;
                        document.getElementById('deleteBtn').style.display = 'block';
                        break;
                }
                
                document.getElementById('modalFormFields').innerHTML = formFields;
                document.getElementById('editModal').style.display = 'block';
            }
            
            function openAddModal(type) {
                currentType = type;
                currentId = '';
                if (type === 'award') {
                    document.getElementById('modalTitle').textContent = 'Add New Project/Certification';
                } else {
                    document.getElementById('modalTitle').textContent = 'Add New ' + type.charAt(0).toUpperCase() + type.slice(1);
                }
                document.getElementById('editType').value = type;
                document.getElementById('editId').value = '';
                document.getElementById('deleteBtn').style.display = 'none';
                
                let formFields = '';
                
                switch(type) {
                    case 'experience':
                        formFields = `
                            <div class="mb-3">
                                <label>Job Title</label>
                                <input type="text" class="form-control" name="job_title" required>
                            </div>
                            <div class="mb-3">
                                <label>Company</label>
                                <input type="text" class="form-control" name="company" required>
                            </div>
                            <div class="mb-3">
                                <label>Description</label>
                                <textarea class="form-control" name="description" rows="4"></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>Start Date</label>
                                    <input type="date" class="form-control" name="start_date">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>End Date (leave empty for present)</label>
                                    <input type="date" class="form-control" name="end_date">
                                </div>
                            </div>
                        `;
                        break;
                        
                    case 'education':
                        formFields = `
                            <div class="mb-3">
                                <label>Institution</label>
                                <input type="text" class="form-control" name="institution" required>
                            </div>
                            <div class="mb-3">
                                <label>Degree</label>
                                <input type="text" class="form-control" name="degree">
                            </div>
                            <div class="mb-3">
                                <label>Field of Study</label>
                                <input type="text" class="form-control" name="field_of_study">
                            </div>
                            <div class="mb-3">
                                <label>GPA</label>
                                <input type="text" class="form-control" name="gpa">
                            </div>
                            <div class="mb-3">
                                <label>Year</label>
                                <input type="text" class="form-control" name="year">
                            </div>
                        `;
                        break;
                        
                    case 'skill':
                        formFields = `
                            <div class="mb-3">
                                <label>Skill Name</label>
                                <input type="text" class="form-control" name="skill_name" required>
                            </div>
                            <div class="mb-3">
                                <label>Icon Class (FontAwesome)</label>
                                <input type="text" class="form-control" name="icon_class" value="fab fa-html5" placeholder="fab fa-html5">
                            </div>
                            <div class="mb-3">
                                <label>Category</label>
                                <input type="text" class="form-control" name="category" value="Programming" required>
                            </div>
                        `;
                        break;
                        
                    case 'award':
                        formFields = `
                            <div class="mb-3">
                                <label>Project/Certification Title</label>
                                <input type="text" class="form-control" name="title" required>
                            </div>
                            <div class="mb-3">
                                <label>Year</label>
                                <input type="text" class="form-control" name="year">
                            </div>
                        `;
                        break;
                }
                
                document.getElementById('modalFormFields').innerHTML = formFields;
                document.getElementById('editModal').style.display = 'block';
            }
            
            function closeModal() {
                document.getElementById('editModal').style.display = 'none';
                document.getElementById('deleteBtn').style.display = 'none';
            }
            
            document.getElementById('editForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                
                fetch('includes/update_content.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        alert(data.message);
                        closeModal();
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred. Please try again.');
                });
            });
            
            function deleteItem() {
                if(!confirm('Are you sure you want to delete this item?')) return;
                
                const formData = new FormData();
                formData.append('type', currentType);
                formData.append('id', currentId);
                formData.append('action', 'delete');
                
                fetch('includes/update_content.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        alert(data.message);
                        closeModal();
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred. Please try again.');
                });
            }
            
            // Close modal when clicking outside
            window.onclick = function(event) {
                const modal = document.getElementById('editModal');
                if(event.target == modal) {
                    closeModal();
                }
            }
        </script>
    </body>
</html>