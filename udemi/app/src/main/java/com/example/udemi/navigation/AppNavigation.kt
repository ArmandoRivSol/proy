package com.example.udemi.navigation

import androidx.compose.runtime.Composable
import androidx.navigation.NavType
import androidx.navigation.compose.NavHost
import androidx.navigation.compose.composable
import androidx.navigation.compose.rememberNavController
import androidx.navigation.navArgument
import com.example.udemi.ui.theme.screens.CertificateScreen
import com.example.udemi.ui.theme.screens.CourseDetailScreen
import com.example.udemi.ui.theme.screens.CoursesScreen
import com.example.udemi.ui.theme.screens.HomeScreen
import com.example.udemi.ui.theme.screens.LibraryScreen
import com.example.udemi.ui.theme.screens.LessonPlayerScreen
import com.example.udemi.ui.theme.screens.LoginScreen
import com.example.udemi.ui.theme.screens.ProfileScreen
import com.example.udemi.ui.theme.screens.RegisterScreen
import com.example.udemi.ui.theme.screens.ReviewScreen
import com.example.udemi.ui.theme.screens.SearchScreen
import com.example.udemi.ui.theme.screens.SplashScreen

@Composable
fun AppNavigation(
    darkModeEnabled: Boolean,
    onToggleDarkMode: (Boolean) -> Unit,
    isLoggedIn: Boolean
) {
    val navController = rememberNavController()

    NavHost(
        navController = navController,
        startDestination = if (isLoggedIn) "home" else "splash"
    ) {
        composable("splash") {
            SplashScreen(
                onGoLogin = {
                    navController.navigate("login") {
                        launchSingleTop = true
                    }
                }
            )
        }

        composable("login") {
            LoginScreen(
                onLoginSuccess = {
                    navController.navigate("home") {
                        popUpTo("login") { inclusive = true }
                        launchSingleTop = true
                    }
                },
                onGoRegister = {
                    navController.navigate("register") {
                        launchSingleTop = true
                    }
                }
            )
        }

        composable("register") {
            RegisterScreen(
                onRegisterSuccess = {
                    navController.navigate("home") {
                        popUpTo("register") { inclusive = true }
                        launchSingleTop = true
                    }
                },
                onGoLogin = {
                    navController.popBackStack()
                }
            )
        }

        composable("home") {
            HomeScreen(
                onCourseClick = { courseId: Int ->
                    navController.navigate("course_detail/$courseId")
                },
                onGoProfile = {
                    navController.navigate("profile") {
                        launchSingleTop = true
                    }
                },
                onGoCourses = {
                    navController.navigate("courses") {
                        launchSingleTop = true
                    }
                },
                onGoSearch = {
                    navController.navigate("search") {
                        launchSingleTop = true
                    }
                },
                onGoLibrary = {
                    navController.navigate("library") {
                        launchSingleTop = true
                    }
                }
            )
        }

        composable("search") {
            SearchScreen(
                onCourseClick = { courseId: Int ->
                    navController.navigate("course_detail/$courseId")
                },
                onGoHome = {
                    navController.navigate("home") {
                        launchSingleTop = true
                    }
                },
                onGoCourses = {
                    navController.navigate("courses") {
                        launchSingleTop = true
                    }
                },
                onGoLibrary = {
                    navController.navigate("library") {
                        launchSingleTop = true
                    }
                },
                onGoProfile = {
                    navController.navigate("profile") {
                        launchSingleTop = true
                    }
                }
            )
        }

        composable("courses") {
            CoursesScreen(
                onCourseClick = { courseId: Int ->
                    navController.navigate("course_detail/$courseId")
                },
                onGoHome = {
                    navController.navigate("home") {
                        launchSingleTop = true
                    }
                },
                onGoProfile = {
                    navController.navigate("profile") {
                        launchSingleTop = true
                    }
                },
                onGoSearch = {
                    navController.navigate("search") {
                        launchSingleTop = true
                    }
                },
                onGoLibrary = {
                    navController.navigate("library") {
                        launchSingleTop = true
                    }
                }
            )
        }

        /*
        |--------------------------------------------------------------------------
        | Biblioteca
        |--------------------------------------------------------------------------
        | Tu LibraryScreen nueva solo recibe:
        | LibraryScreen(onOpenCourse = ...)
        */
        composable("library") {
            LibraryScreen(
                onOpenCourse = { courseId: Int ->
                    navController.navigate("course_detail/$courseId")
                }
            )
        }

        composable("profile") {
            ProfileScreen(
                onGoHome = {
                    navController.navigate("home") {
                        launchSingleTop = true
                    }
                },
                onGoSearch = {
                    navController.navigate("search") {
                        launchSingleTop = true
                    }
                },
                onGoCourses = {
                    navController.navigate("courses") {
                        launchSingleTop = true
                    }
                },
                onGoLibrary = {
                    navController.navigate("library") {
                        launchSingleTop = true
                    }
                },
                darkModeEnabled = darkModeEnabled,
                onToggleDarkMode = onToggleDarkMode,
                onLoggedOut = {
                    navController.navigate("login") {
                        popUpTo(navController.graph.id) {
                            inclusive = true
                        }
                        launchSingleTop = true
                    }
                }
            )
        }

        composable(
            route = "course_detail/{courseId}",
            arguments = listOf(
                navArgument("courseId") {
                    type = NavType.IntType
                }
            )
        ) { backStackEntry ->
            val courseId = backStackEntry.arguments?.getInt("courseId") ?: 0

            CourseDetailScreen(
                courseId = courseId,
                onStartCourse = { lessonId: Int ->
                    navController.navigate("lesson_player/$courseId/$lessonId")
                },
                onBack = {
                    navController.popBackStack()
                }
            )
        }

        composable(
            route = "lesson_player/{courseId}/{lessonId}",
            arguments = listOf(
                navArgument("courseId") {
                    type = NavType.IntType
                },
                navArgument("lessonId") {
                    type = NavType.IntType
                }
            )
        ) { backStackEntry ->
            val courseId = backStackEntry.arguments?.getInt("courseId") ?: 0
            val lessonId = backStackEntry.arguments?.getInt("lessonId") ?: 0

            LessonPlayerScreen(
                courseId = courseId,
                lessonIndex = lessonId,
                onNextLesson = { nextLessonId: Int ->
                    navController.navigate("lesson_player/$courseId/$nextLessonId") {
                        launchSingleTop = true
                    }
                },
                onFinishCourse = {
                    navController.navigate("review/$courseId") {
                        launchSingleTop = true
                    }
                },
                onBack = {
                    navController.popBackStack()
                }
            )
        }

        composable(
            route = "review/{courseId}",
            arguments = listOf(
                navArgument("courseId") {
                    type = NavType.IntType
                }
            )
        ) { backStackEntry ->
            val courseId = backStackEntry.arguments?.getInt("courseId") ?: 0

            ReviewScreen(
                courseId = courseId,
                onReviewSent = {
                    navController.navigate("certificate/$courseId") {
                        popUpTo("review/$courseId") {
                            inclusive = true
                        }
                        launchSingleTop = true
                    }
                },
                onBack = {
                    navController.popBackStack()
                }
            )
        }

        /*
        |--------------------------------------------------------------------------
        | Certificado
        |--------------------------------------------------------------------------
        | Tu CertificateScreen nueva recibe:
        | CertificateScreen(courseId = ..., onBack = ...)
        */
        composable(
            route = "certificate/{courseId}",
            arguments = listOf(
                navArgument("courseId") {
                    type = NavType.IntType
                }
            )
        ) { backStackEntry ->
            val courseId = backStackEntry.arguments?.getInt("courseId") ?: 0

            CertificateScreen(
                courseId = courseId,
                onBack = {
                    navController.navigate("library") {
                        popUpTo("home") {
                            inclusive = false
                        }
                        launchSingleTop = true
                    }
                }
            )
        }
    }
}