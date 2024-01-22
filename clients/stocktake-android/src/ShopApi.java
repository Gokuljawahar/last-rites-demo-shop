package test.example.stocktake;

public final class ShopApi {
    private static final String ITEMS = "items";

    private final String base;

    public ShopApi(String base) {
        this.base = base;
    }

    private String url(String area, String action) {
        return base + "/" + area + "/" + action;
    }

    /** Sends the finished count. Http signs in and adds the form token to every post. */
    public int sendCount(String json) throws java.io.IOException {
        return Http.post(url(ITEMS, "countUpload"), json);
    }

    public String findItem(String barcode) throws java.io.IOException {
        return Http.get(url(ITEMS, "suggest") + "?term=" + barcode);
    }
}
