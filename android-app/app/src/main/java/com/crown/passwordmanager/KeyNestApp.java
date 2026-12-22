package com.crown.passwordmanager;

import android.app.Activity;
import android.app.Application;
import android.content.res.TypedArray;
import android.graphics.Color;
import android.os.Build;
import android.os.Bundle;
import android.view.View;

import androidx.annotation.NonNull;
import androidx.annotation.Nullable;
import androidx.core.graphics.Insets;
import androidx.core.view.ViewCompat;
import androidx.core.view.WindowInsetsCompat;

/**
 * Apps targeting Android 15+ are drawn edge-to-edge: behind the status bar,
 * navigation bar and keyboard. This pads every screen's content by those
 * areas so nothing is hidden, and fills the padding with the status bar
 * colour from the theme so the top strip keeps its old look.
 */
public class KeyNestApp extends Application {

    @Override
    public void onCreate() {
        super.onCreate();
        if (Build.VERSION.SDK_INT < 35) {
            return; // Android 10-14: the system already keeps content clear of the bars.
        }
        registerActivityLifecycleCallbacks(new ActivityLifecycleCallbacks() {
            @Override
            public void onActivityPostCreated(@NonNull Activity activity, @Nullable Bundle state) {
                View content = activity.findViewById(android.R.id.content);
                // Window.getStatusBarColor() is always transparent on Android 15+,
                // so read the colour from the theme instead.
                TypedArray a = activity.obtainStyledAttributes(new int[]{android.R.attr.statusBarColor});
                content.setBackgroundColor(a.getColor(0, Color.BLACK));
                a.recycle();
                ViewCompat.setOnApplyWindowInsetsListener(content, (v, windowInsets) -> {
                    Insets bars = windowInsets.getInsets(
                            WindowInsetsCompat.Type.systemBars()
                                    | WindowInsetsCompat.Type.displayCutout()
                                    | WindowInsetsCompat.Type.ime());
                    v.setPadding(bars.left, bars.top, bars.right, bars.bottom);
                    return WindowInsetsCompat.CONSUMED;
                });
            }

            @Override public void onActivityCreated(@NonNull Activity a, @Nullable Bundle s) { }
            @Override public void onActivityStarted(@NonNull Activity a) { }
            @Override public void onActivityResumed(@NonNull Activity a) { }
            @Override public void onActivityPaused(@NonNull Activity a) { }
            @Override public void onActivityStopped(@NonNull Activity a) { }
            @Override public void onActivitySaveInstanceState(@NonNull Activity a, @NonNull Bundle s) { }
            @Override public void onActivityDestroyed(@NonNull Activity a) { }
        });
    }
}
