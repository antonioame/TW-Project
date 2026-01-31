<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="user_page.css">
        <link rel="stylesheet" href="..\main_page\header_autenticated_stylesheet.css">
        <link rel="stylesheet" href="..\main_page\footer_stylesheet.css">
        <script type="module" src="user_page_init.js" defer></script>
    </head>
    <body>
        <?php include '..\main_page\header_autenticated.php'; ?>

        <div class="v-box full justify-start" id="main-container">
            <div id="username-container" class="h-box justify-between align-center hidden">
                <h2 id="account"></h2>
                <form id="logout-form">
                    <button class="control danger" type="submit">Logout</button>
                </form>
            </div>
            
            <hr> <div class="v-box expansive" id="data-container">
                
                <section id="personal-details-section" class="v-box full">
                    <h2 class="form-title">Personal details</h2>
                    <form id="personal-details-form" class="v-box align-start" method="post">
                        <div class="v-box full">
                            <input disabled data-not-empty placeholder="name" id="name" name="name" class="control" type="text">
                            <input disabled data-not-empty placeholder="surname" id="surname" name="surname" class="control" type="text">
                            <input disabled data-not-empty data-date-in-range placeholder="birthdate" class="control" type="date" name="birthdate" id="birthdate" onfocus="(this.type='date')" onblur="if(!this.value)this.type='text'">
                            <input disabled data-not-empty data-email-format placeholder="email" id="email" name="email" class="control" type="email">
                        </div>
                        <div class="h-box">
                            <button id="personal-details-saver" class="control hidden" type="submit">Salva</button>
                            <button id="modify-enabler" class="control" type="button">Modifica</button>
                        </div>
                    </form>
                </section>

                <hr>
                
                <section id="account-security-section" class="v-box full">
                    <h2 class="form-title">Account security</h2>
                    <form id="account-security-form" class="v-box align-start" method="post">
                        <button id="change-password-enabler" class="control" type="button">Modifica password</button>
                        
                        <div class="v-box hidden" id="change-password-container">
                            <input data-not-empty data-password-format placeholder="old password" class="control" type="password" name="old-password" id="old-password">
                            <input data-not-empty data-password-format placeholder="new password" class="control" type="password" name="new-password" id="new-password">
                            <input data-not-empty data-password-format data-password-identical="new-password" placeholder="confirm new password" class="control" type="password" name="confirm-new-password" id="confirm-new-password">
                            <button id="change-password-saver" class="control" type="submit">Save</button>
                        </div>
                    </form>
                </section>

            </div>
        </div>

        <?php include '..\main_page\footer.html'; ?>
    </body>
</html>