<style>
  .circle {
width: 20px;
height: 20px;
margin-right: 8px;
}
</style>

<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav"  id="sidebar-nav">
      <li class="nav-item">
        <a class="nav-link " href="blog-detail" style="background-color: #2a3695; color: #fff;">
        <img src="assets/img/dashboard.png" alt="" class="circle">
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#tables-nav" data-bs-toggle="collapse" href="#">
          <img src="assets/img/home.png" alt="" class="circle"><span>Home</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="index">
              <i class="bi bi-circle"></i><span>Home Details</span>
            </a>
          </li>
         
        </ul>
      </li>
      <!-- End Tables Nav -->
      <!-- <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#tables-nav" data-bs-toggle="collapse" href="#">
          <img src="assets/img/about.png" alt="" class="circle"><span>About</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="#">
              <i class="bi bi-circle"></i><span>About Details</span>
            </a>
          </li>
         
        </ul>
      </li> -->
      <!-- End Tables Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
          <img src="assets/img/blog.png" alt="" class="circle"><span>Blog</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="components-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="blog-detail">
              <i class="bi bi-circle"></i><span>Blog Details</span>
            </a>
          </li>
         
        </ul>
      </li>
      <!-- <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#forms-nav" data-bs-toggle="collapse" href="#">
          <img src="assets/img/gallery.png" alt="" class="circle"><span>Gallery</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="forms-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="gallery-detail">
              <i class="bi bi-circle"></i><span>Gallery Details</span>
            </a>
          </li>
        </ul>
      </li> -->
      <!-- End Components Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#forms-nav" data-bs-toggle="collapse" href="#">
          <img src="assets/img/product.png" alt="" class="circle"><span>Product</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="forms-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="product-detail">
              <i class="bi bi-circle"></i><span>Product Details</span>
            </a>
          </li>
         
        </ul>
      </li>
      <!-- End Forms Nav -->
<!-- 
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#charts-nav" data-bs-toggle="collapse" href="#">
          <img src="assets/img/project.png" alt="" class="circle"><span>Project</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="charts-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="project-detail">
              <i class="bi bi-circle"></i><span>Project Details</span>
            </a>
          </li>
         
        </ul>
      </li> -->
      <!-- End Charts Nav -->
<!-- 
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#icons-nav" data-bs-toggle="collapse" href="#">
          <img src="assets/img/client.png" alt="" class="circle"><span>Clients</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="icons-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="clients-detail">
              <i class="bi bi-circle"></i><span>Client Details</span>
            </a>
          </li>
        </ul>
      </li> -->
      <!-- End Icons Nav -->
      <!-- <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#icons-nav" data-bs-toggle="collapse" href="#">
          <img src="assets/img/investor.png" alt="" class="circle"><span>Investors</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="icons-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="investor-detail">
              <i class="bi bi-circle"></i><span>Investors Details</span>
            </a>
          </li>
        </ul>
      </li> -->
      <!-- End Icons Nav -->
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#icons-nav" data-bs-toggle="collapse" href="#">
          <img src="assets/img/contact.png" alt="" class="circle"><span>Contact</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="icons-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="contact-detail">
              <i class="bi bi-circle"></i><span>Contact Details</span>
            </a>
          </li>
        </ul>
      </li>
      <!-- End Icons Nav -->
      <!-- <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#icons-nav" data-bs-toggle="collapse" href="#">
          <img src="assets/img/social.png" alt="" class="circle"><span>Social Media Link</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="icons-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
          <li>
            <a href="social-media-link">
              <i class="bi bi-circle"></i><span>Add Social Media Link</span>
            </a>
          </li>
        </ul>
      </li> -->
      <!-- End Icons Nav -->
      
      <li class="nav-item">
        <a class="nav-link collapsed" href="trash">
          <i class="bi bi-trash"></i><span>Trash</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="instagram-posts.php">
          <i class="bi bi-instagram"></i><span>Instagram Posts</span>
        </a>
      </li>
     </ul>

  </aside>
