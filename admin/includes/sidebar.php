<nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse position-fixed">

        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php if($page == "dashboard"){echo "active";}?>" aria-current="page" href="index.php">
                    <span data-feather="home"></span>
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php if($page == "posts" || $page == "write_posts"){echo "active";}?>" href="posts.php">
                    <span data-feather="file-plus"></span>
                    Posts
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php if($page == "comments"){echo "active";}?>" href="comments.php">
                    <span data-feather="message-square"></span>
                    Comments
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php if($page == "categories"){echo "active";}?>" href="categories.php">
                    <span data-feather="list"></span>
                    Categories
                </a>
            </li>
        </ul>
</nav>
