function Script() {
  var vm = this;

  this.registerEvents = function() {
    document.addEventListener('click', function(e) {
      var targetElement = e.target;
      var classList = targetElement.classList;

      if (targetElement.classList.contains('deleteUser')) {
        e.preventDefault();

        var uId = targetElement.dataset.userid;
        var fName = targetElement.dataset.fname;

        var confirmation = confirm('Are you sure to delete ' + fName + '?');
        if (confirmation) {
          var form = document.createElement('form');
          form.method = 'POST';
          form.action = 'DATABASENILAJIM/delete.php';

          var inputId = document.createElement('input');
          inputId.type = 'hidden';
          inputId.name = 'id';
          inputId.value = uId;

          var inputTable = document.createElement('input');
          inputTable.type = 'hidden';
          inputTable.name = 'table';
          inputTable.value = 'users';

          form.appendChild(inputId);
          form.appendChild(inputTable);

          document.body.appendChild(form);
          form.submit();
        }
      }

     
    });

    
  };

  this.initialize = function() {
    this.registerEvents();
  };
}

var script = new Script();
script.initialize();
