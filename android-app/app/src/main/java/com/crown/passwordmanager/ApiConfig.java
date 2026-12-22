package com.crown.passwordmanager;

/**
 * All server URLs in one place. To point the app at another server
 * (e.g. local XAMPP at http://10.0.2.2/keynest/backend/api/), change BASE_URL only.
 */
public final class ApiConfig {

    public static final String BASE_URL = "https://rajzalavadiya.in/keynest/backend/api/";

    public static final String LOGIN           = BASE_URL + "auth/login.php";
    public static final String REGISTER        = BASE_URL + "auth/register.php";
    public static final String CHANGE_PASSWORD = BASE_URL + "auth/change-password.php";
    public static final String FORGOT_PASSWORD = BASE_URL + "auth/forgot-password.php";

    public static final String VAULT_LIST   = BASE_URL + "vault/list.php";
    public static final String VAULT_ADD    = BASE_URL + "vault/add.php";
    public static final String VAULT_UPDATE = BASE_URL + "vault/update.php";
    public static final String VAULT_DELETE = BASE_URL + "vault/delete.php";

    public static final String CONTACT = BASE_URL + "contact.php";

    private ApiConfig() {
    }
}
