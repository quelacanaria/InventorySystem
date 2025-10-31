function Script() {
  var vm = this;

  this.registerEvents = function() {
    document.addEventListener('click', function(e) {
      var targetElement = e.target;
      var classList = targetElement.classList;

      if (targetElement.classList.contains('deleteProduct')) {
        e.preventDefault();

        var pId = targetElement.dataset.prodid;
        var pName = targetElement.dataset.pname;

        var confirmation = confirm('Are you sure to delete ' + pName + '?');
        if (confirmation) {
          var form = document.createElement('form');
          form.method = 'POST';
          form.action = 'DATABASENILAJIM/delete.php';

          var inputId = document.createElement('input');
          inputId.type = 'hidden';
          inputId.name = 'id';
          inputId.value = pId;

          var inputTable = document.createElement('input');
          inputTable.type = 'hidden';
          inputTable.name = 'table';
          inputTable.value = 'products';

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
