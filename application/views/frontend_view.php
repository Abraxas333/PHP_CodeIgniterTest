
<html>
    <head>
        <meta charset=UTF-8>
        <title>PHP Einstellungstest Database Projekt</title>
        <style type="text/css">
        
            body {
                background-color: aliceblue;
                margin: 1rem;
                font: 1rem/1.5 Helvetica, Arial, sans-serif;
                color: dimgray;
            }            


            #container {
                display: flex;
                flex-direction: column;
                justify-content: center; 
                align-items: stretch;
                max-width: 800px; 
                margin: 3rem auto;
                padding: 2rem;
                border: 0.15rem solid lightgray;
                border-radius: 0.5rem;
                box-shadow: 0 0 1rem lightgray;
                gap: 2rem;
            }

            h1 {
                margin-left: 0 0 1rem 0;
                text-align: center;
            }

            #form,
            #import-form,
            #export-form {
                width: 100%;
                padding-top: 3rem;
            }


            .section-title {
                font-weight: bold;
                margin-bottom: 0.5rem;
            }


            form {
                display: flex;
                flex-direction: column;
                gap: 0.25rem;
            }

            
            input {
                
                margin-top: 10px;
                margin: auto;
                
            }

            label {
                
                float: left;
                padding-left: 10px;
                padding-right: 5px;
            }

            #button {
                width: 181px;
                height: 33px;
                margin-top: 20px;
                margin-left: 12px;
            }


            .form-row {
                display: flex;
                flex-direction: column;
            }


            label {
                margin-bottom: 0.25rem;
                font-size: 0.9rem;
                color: 'slategray';
            }

            input { 
                padding: 0.4rem 0.6rem;
                border: 1px gray;
                border-radius: 0.25rem;
                font-size: 0.95rem;
                width: 100%;
                box-sizing: border-box;
            }


            .link-button {
                display: inline-block;
                padding: 0.4rem 0.8rem;
                border-radius: 0.25rem;
                background-color: darkslategray;
                color: white;
                font-size: 0.9rem;
                margin-top: 1rem;
                margin-bottom: 1rem;
                
            }

            table {
                width: 100%;
                border-collapse: collapse;
                font-size: 0.9rem;
            }

            thead {
                background-color: whitesmoke;
            }

            th, td {
                padding: 0.5rem 0.75rem;
                text-align: left;
                border-bottom: 1px solid lightgray;
            }

            .error {
                color: red;
            }

            .success {
                color: darkgreen;
            }

        </style>
    </head>
    <body>
        <div id="container">
            <h1>PHP Testground</h1>

            <!---Projekt anlegen--->
            <div id="form">
                <div class="section-title">Projekt speichern</div>              
                <form action="<?= base_url('project_controller/store') ?>" method="post">
                <div class="input-row">
                    <label for="name">Name:</label><br>
                    <input type="text" id='name' name="name">
                </div>
                <div class="input-row">
                    <label for="budget">Budget:</label><br>
                    <input type="number" id='budget' name="budget" step="1">
                <div>
                <button id="button" type="submit">save</button>
                </form>                
            </div>

            <!--- CSV Import --->
             <div id="import-form">
                <div class="section-title">Projekte per CSV importieren</div>
            
                <?php
                $error   = $this->session->flashdata('ERROR');
                $success = $this->session->flashdata('SUCCESS');
                ?>   
            
                <?php if (!empty($error)): ?>
                    <p class="error"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <p class="success"><?= htmlspecialchars($success) ?></p>
                <?php endif; ?>

                <form action="<?= base_url('project_controller/import') ?>" method="post" enctype="multipart/form-data">
                    <div class="form-row">
                        <label for="file">CSV-Datei wählen:</label>
                        <input type="file" id="file" name="file" accept=".csv" required>
                    </div>
                    <button id="button" type="submit" name="Import">CSV importieren</button>
                </form>
            </div>
          
            <!---Export & Tabelle--->
            <div id="export-form">
                <table>               
                <tr>
                    <th>Name</th>
                    <th>Budget</th>
                    <th>Status</th>
                </tr>
                <?php foreach($projectData as $key=>$value): ?>
                    <tr>
                    <td><?= htmlspecialchars($value['name'])?></td>
                    <td><?= htmlspecialchars($value['budget'])?></td>
                    <td><?= htmlspecialchars($value['status'])?></td>
                <?php endforeach;?>              
                </table>
                <a class="link-button" href='<?= base_url() ?>project_controller/export'>Projekte als CSV exportieren</a>   
            </div>
        </div>
    </body>
</html>