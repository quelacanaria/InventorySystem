<?php

$users = include('DATABASENILAJIM/show.php');
 $user = $_SESSION['user'];
?>

<nav>
  <div class="logo-name">
    <div class="logo-image">
    </div>
   <span class="logo_name">Avon Inventory System</span>
  </div>
  <div class="menu-items">
    <ul class="nav-links">
      <li><a href="./dashboard.php">
        <i class="uil uil-estate"></i>
        <span class="link-name">Dashboard</span>
      </a></li>
      <li class="dropdown">
        <a href="#">
          <i class="uil uil-shopping-bag"></i>
          <span class="link-name">Beauty Products Management</span>
        </a>
        <div class="dropdown-menu">
          <a href="./beauty-products.php"><i class="uil uil-plus"></i>Add Products</a>
          <a href="./view-products.php"><i class="uil uil-clipboard"></i>View Products</a>
        </div>
      </li>
      <li class="dropdown2">
        <a href="#">
        <i class="uil uil-print"></i>
        <span class="link-name">Generate Reports</span>
      </a>
      <div class="dropdown-menu2">
          <a href="./low-stocks.php"><i class="uil uil-chart-down"></i>Low Stocks</a>
          <a href="./1monthexp.php"><i class="uil uil-calendar-alt"></i>1 Month to Expire</a>
          <a href="./expired-products.php"><i class="uil uil-calendar-alt"></i> Expired</a>
        </div>
    </li>
    <li class="dropdown5">
      <a href="#">
        <i class="uil uil-archive"></i>
        <span class="link-name">Archives</span>
      </a>
      <div class="dropdown-menu5">
          <a href="./Archives.php"><i class="uil uil-archive"></i>Archived Products</a>
          <?php  if($user['position'] == 'Admin'){?>
          <a href="./Archive-users.php"><i class="uil uil-archive"></i>Archived Users</a>
        <?php }?>
        </div>
    </li>
     <?php  if($user['position'] == 'Admin'){?>
    <li class="dropdown3">
        <a href="#">
        <i class="uil uil-user"></i>
        <span class="link-name">Users Management</span>
      </a>
      <div class="dropdown-menu3">
          <a href="./users-add.php"><i class="uil uil-user-plus"></i>Add Users</a>
          <a href="./view-users.php"><i class="uil uil-user"></i>View Users</a>
        </div>
    </li>
  <?php } ?>
    <li onclick="printPage()">
        <a href="#">
        <i class="uil uil-print"></i>
        <span class="link-name">Print</span>
      </a>
      </li>
      <li>
 <a href="#">       
       <form action="" method="GET" class="search-form">
       <input id="search" type="text" name="search" placeholder="Search by name or description" value="<?= $searchTerm ?>">
       <button id="but" type="submit"><i class="uil uil-search"></i></button>
       </form>
      </a>
      </li>
       <?php  if($user['position'] == 'Admin'){?>
        <li class="dropdown6">
          <a href="#">
        <i class="uil uil-history"></i>
        <span class="link-name">Logs</span>
      </a>
      <div class="dropdown-menu6">
          <a href="./login_logs.php"><i class="uil uil-history"></i>Login Logs</a>
          <a href="#" onclick="deleteActivityLogs()"><i class="uil uil-trash-alt"></i>Delete Login Logs</i></a>
          <a href="./activity_logs.php"><i class="uil uil-history"></i>Activity Logs</a>
          <a href="#" onclick="deleteActivityLogs2()"><i class="uil uil-trash-alt"></i>Delete Activity Logs</i></a>
        </div>
    </li>
  <?php } ?>
   <ul>
      <li><a href="./logout.php">
        <i class="uil uil-signout"></i>
        <span class="link-name">Logout</span>
      </a></li>
   </ul>
  </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const dropdownToggle = document.querySelector('.dropdown > a');
  const dropdownMenu = document.querySelector('.dropdown-menu');

  dropdownMenu.style.display = 'none'; // Hide the dropdown menu by default

  dropdownToggle.addEventListener('click', function(event) {
    event.preventDefault();
    toggleDropdownMenu();
  });

  document.addEventListener('click', function(event) {
    const targetElement = event.target;
    if (!targetElement.closest('.dropdown')) {
      hideDropdownMenu();
    }
  });

  function toggleDropdownMenu() {
    if (dropdownMenu.style.display === 'block') {
      hideDropdownMenu();
    } else {
      showDropdownMenu();
    }
  }

  function showDropdownMenu() {
    dropdownMenu.style.display = 'block';
  }

  function hideDropdownMenu() {
    dropdownMenu.style.display = 'none';
  }
});

document.addEventListener('DOMContentLoaded', function() {
  const dropdownToggle = document.querySelector('.dropdown2 > a');
  const dropdownMenu = document.querySelector('.dropdown-menu2');

  dropdownMenu.style.display = 'none'; // Hide the dropdown menu by default

  dropdownToggle.addEventListener('click', function(event) {
    event.preventDefault();
    toggleDropdownMenu();
  });

  document.addEventListener('click', function(event) {
    const targetElement = event.target;
    if (!targetElement.closest('.dropdown2')) {
      hideDropdownMenu();
    }
  });

  function toggleDropdownMenu() {
    if (dropdownMenu.style.display === 'block') {
      hideDropdownMenu();
    } else {
      showDropdownMenu();
    }
  }

  function showDropdownMenu() {
    dropdownMenu.style.display = 'block';
  }

  function hideDropdownMenu() {
    dropdownMenu.style.display = 'none';
  }
});

document.addEventListener('DOMContentLoaded', function() {
  const dropdownToggle = document.querySelector('.dropdown3 > a');
  const dropdownMenu = document.querySelector('.dropdown-menu3');

  dropdownMenu.style.display = 'none'; // Hide the dropdown menu by default

  dropdownToggle.addEventListener('click', function(event) {
    event.preventDefault();
    toggleDropdownMenu();
  });

  document.addEventListener('click', function(event) {
    const targetElement = event.target;
    if (!targetElement.closest('.dropdown3')) {
      hideDropdownMenu();
    }
  });

  function toggleDropdownMenu() {
    if (dropdownMenu.style.display === 'block') {
      hideDropdownMenu();
    } else {
      showDropdownMenu();
    }
  }

  function showDropdownMenu() {
    dropdownMenu.style.display = 'block';
  }

  function hideDropdownMenu() {
    dropdownMenu.style.display = 'none';
  }
});

document.addEventListener('DOMContentLoaded', function() {
  const dropdownToggle = document.querySelector('.dropdown5 > a');
  const dropdownMenu = document.querySelector('.dropdown-menu5');

  dropdownMenu.style.display = 'none'; // Hide the dropdown menu by default

  dropdownToggle.addEventListener('click', function(event) {
    event.preventDefault();
    toggleDropdownMenu();
  });

  document.addEventListener('click', function(event) {
    const targetElement = event.target;
    if (!targetElement.closest('.dropdown5')) {
      hideDropdownMenu();
    }
  });

  function toggleDropdownMenu() {
    if (dropdownMenu.style.display === 'block') {
      hideDropdownMenu();
    } else {
      showDropdownMenu();
    }
  }

  function showDropdownMenu() {
    dropdownMenu.style.display = 'block';
  }

  function hideDropdownMenu() {
    dropdownMenu.style.display = 'none';
  }
});

document.addEventListener('DOMContentLoaded', function() {
  const dropdownToggle = document.querySelector('.dropdown6 > a');
  const dropdownMenu = document.querySelector('.dropdown-menu6');

  dropdownMenu.style.display = 'none'; // Hide the dropdown menu by default

  dropdownToggle.addEventListener('click', function(event) {
    event.preventDefault();
    toggleDropdownMenu();
  });

  document.addEventListener('click', function(event) {
    const targetElement = event.target;
    if (!targetElement.closest('.dropdown6')) {
      hideDropdownMenu();
    }
  });

  function toggleDropdownMenu() {
    if (dropdownMenu.style.display === 'block') {
      hideDropdownMenu();
    } else {
      showDropdownMenu();
    }
  }

  function showDropdownMenu() {
    dropdownMenu.style.display = 'block';
  }

  function hideDropdownMenu() {
    dropdownMenu.style.display = 'none';
  }
});

function deleteActivityLogs() {
    if (confirm("Are you sure you want to delete all login logs? This action cannot be undone.")) {
        // Create a form element dynamically
        var form = document.createElement("form");
        form.method = "post";
        form.action = "DATABASENILAJIM/deletelogs.php";

        // Create an input element to hold the delete value
        var deleteInput = document.createElement("input");
        deleteInput.type = "hidden";
        deleteInput.name = "delete";
        deleteInput.value = "true";

        // Append the input element to the form
        form.appendChild(deleteInput);

        // Append the form to the body and submit it
        document.body.appendChild(form);
        form.submit();
    }
}

function deleteActivityLogs2() {
    if (confirm("Are you sure you want to delete all activity logs? This action cannot be undone.")) {
        // Create a form element dynamically
        var form = document.createElement("form");
        form.method = "post";
        form.action = "DATABASENILAJIM/deleteactivitylogs.php";

        // Create an input element to hold the delete value
        var deleteInput = document.createElement("input");
        deleteInput.type = "hidden";
        deleteInput.name = "delete";
        deleteInput.value = "true";

        // Append the input element to the form
        form.appendChild(deleteInput);

        // Append the form to the body and submit it
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
<script>
    function printPage() {
            window.print();
        }
</script>
