<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Tabel Perkalian 1-10</title>
  <style>
    body{
      font-family: Arial, Helvetica, sans-serif;
      padding: 20px;
      background: #fff;
    }
    table {
      border-collapse: collapse;
      margin: 0 auto;
      box-shadow: 0 0 0 3px #ddd;
    }
    th, td {
      border: 2px solid #777;
      width: 48px;
      height: 40px;
      text-align: center;
      vertical-align: middle;
      font-weight: 700;
      font-size: 16px;
    }


    thead th {
      background: #2ecc71; 
      color: #003300;
    }


    tbody th {
      background: #2ecc71; 
      color: #003300;
      width: 60px;
    }


    td.cell {
      background: #5fe0ff; 
      color: #003; 
    }

 
    td.square {
      background: #ffd54f; 
      color: #003;
    }

    caption {
      caption-side: top;
      margin-bottom: 10px;
      font-size: 18px;
      font-weight: bold;
    }
  </style>
</head>
<body>

  <table id="multiplication">
    <caption> Tabel Perkalian 1 s.d. 10 </caption>
    <thead>
      <tr>
        <th>bilangan</th> 
      </tr>
    </thead>
    <tbody>
    </tbody>
  </table>

  <script>
    const table = document.getElementById('multiplication');
    const theadRow = table.querySelector('thead tr');
    const tbody = table.querySelector('tbody');

    for (let j = 1; j <= 10; j++) {
      const th = document.createElement('th');
      th.textContent = j;
      theadRow.appendChild(th);
    }


    for (let i = 1; i <= 10; i++) {
      const tr = document.createElement('tr');

  
      const rowHeader = document.createElement('th');
      rowHeader.textContent = i;
      tr.appendChild(rowHeader);


      for (let j = 1; j <= 10; j++) {
        const td = document.createElement('td');
        const prod = i * j;
        td.textContent = prod;
        td.classList.add('cell');

    
        if (i === j) {
          td.classList.add('square');
        }

        tr.appendChild(td);
      }

      tbody.appendChild(tr);
    }
  </script>

</body>
</html>
