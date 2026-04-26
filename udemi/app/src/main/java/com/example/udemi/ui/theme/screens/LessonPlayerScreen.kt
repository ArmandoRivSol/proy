package com.example.udemi.ui.theme.screens

import android.content.Intent
import android.net.Uri
import android.view.View
import android.webkit.CookieManager
import android.webkit.WebChromeClient
import android.webkit.WebResourceRequest
import android.webkit.WebSettings
import android.webkit.WebView
import android.webkit.WebViewClient
import androidx.compose.foundation.background
import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.PaddingValues
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.aspectRatio
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.layout.width
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.filled.ArrowBack
import androidx.compose.material.icons.filled.CheckCircle
import androidx.compose.material.icons.filled.OpenInNew
import androidx.compose.material.icons.filled.PlayCircle
import androidx.compose.material.icons.filled.Refresh
import androidx.compose.material3.Button
import androidx.compose.material3.Card
import androidx.compose.material3.CircularProgressIndicator
import androidx.compose.material3.Icon
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.OutlinedButton
import androidx.compose.material3.Scaffold
import androidx.compose.material3.Text
import androidx.compose.runtime.Composable
import androidx.compose.runtime.DisposableEffect
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.getValue
import androidx.compose.runtime.remember
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import androidx.compose.ui.viewinterop.AndroidView
import androidx.core.net.toUri
import androidx.lifecycle.compose.collectAsStateWithLifecycle
import androidx.lifecycle.viewmodel.compose.viewModel
import androidx.media3.common.MediaItem
import androidx.media3.exoplayer.ExoPlayer
import androidx.media3.ui.PlayerView
import com.example.udemi.viewmodel.LessonFlowViewModel

@Composable
fun LessonPlayerScreen(
    courseId: Int,
    lessonIndex: Int,
    onNextLesson: (Int) -> Unit,
    onFinishCourse: () -> Unit,
    onBack: () -> Unit
) {
    val lessonId = lessonIndex
    val viewModel: LessonFlowViewModel = viewModel()
    val uiState by viewModel.uiState.collectAsStateWithLifecycle()
    val context = LocalContext.current

    LaunchedEffect(courseId, lessonId) {
        viewModel.loadLesson(
            courseId = courseId.toLong(),
            lessonId = lessonId.toLong()
        )
    }

    when {
        uiState.isLoading -> {
            Box(
                modifier = Modifier.fillMaxSize(),
                contentAlignment = Alignment.Center
            ) {
                CircularProgressIndicator()
            }
        }

        uiState.error != null -> {
            Box(
                modifier = Modifier
                    .fillMaxSize()
                    .padding(16.dp),
                contentAlignment = Alignment.Center
            ) {
                Card(shape = RoundedCornerShape(24.dp)) {
                    Column(
                        modifier = Modifier.padding(24.dp),
                        horizontalAlignment = Alignment.CenterHorizontally
                    ) {
                        Text(
                            text = uiState.error ?: "No se pudo abrir la lección",
                            style = MaterialTheme.typography.bodyLarge
                        )

                        Spacer(modifier = Modifier.height(12.dp))

                        Button(
                            onClick = {
                                viewModel.loadLesson(
                                    courseId = courseId.toLong(),
                                    lessonId = lessonId.toLong()
                                )
                            },
                            shape = RoundedCornerShape(16.dp)
                        ) {
                            Icon(
                                imageVector = Icons.Default.Refresh,
                                contentDescription = null
                            )

                            Spacer(modifier = Modifier.width(8.dp))

                            Text("Reintentar")
                        }

                        Spacer(modifier = Modifier.height(8.dp))

                        OutlinedButton(
                            onClick = onBack,
                            shape = RoundedCornerShape(16.dp)
                        ) {
                            Text("Volver")
                        }
                    }
                }
            }
        }

        uiState.lessonResponse != null -> {
            val lesson = uiState.lessonResponse!!.lesson
            val nextLesson = uiState.lessonResponse!!.next_lesson
            val videoUrl = lesson.video_url.orEmpty()
            val isYoutube = isYoutubeUrl(videoUrl)

            Scaffold { innerPadding ->
                LazyColumn(
                    modifier = Modifier
                        .fillMaxSize()
                        .background(MaterialTheme.colorScheme.background)
                        .padding(innerPadding)
                        .padding(horizontal = 16.dp),
                    contentPadding = PaddingValues(bottom = 28.dp)
                ) {
                    item {
                        Spacer(modifier = Modifier.height(16.dp))

                        Row(
                            verticalAlignment = Alignment.CenterVertically,
                            modifier = Modifier
                                .clickable { onBack() }
                                .padding(vertical = 8.dp)
                        ) {
                            Icon(
                                imageVector = Icons.Default.ArrowBack,
                                contentDescription = "Volver"
                            )

                            Spacer(modifier = Modifier.width(8.dp))

                            Text(
                                text = "Volver",
                                style = MaterialTheme.typography.bodyLarge
                            )
                        }

                        Spacer(modifier = Modifier.height(12.dp))

                        Text(
                            text = lesson.title,
                            style = MaterialTheme.typography.headlineSmall,
                            fontWeight = FontWeight.Bold
                        )

                        Spacer(modifier = Modifier.height(6.dp))

                        Text(
                            text = "Vistas: ${lesson.views_count}",
                            style = MaterialTheme.typography.bodyMedium,
                            color = MaterialTheme.colorScheme.onSurface.copy(alpha = 0.72f)
                        )

                        Spacer(modifier = Modifier.height(18.dp))

                        Card(
                            modifier = Modifier.fillMaxWidth(),
                            shape = RoundedCornerShape(24.dp)
                        ) {
                            Column(
                                modifier = Modifier.padding(16.dp)
                            ) {
                                Box(
                                    modifier = Modifier
                                        .fillMaxWidth()
                                        .aspectRatio(16f / 9f)
                                        .background(
                                            color = MaterialTheme.colorScheme.primary.copy(alpha = 0.10f),
                                            shape = RoundedCornerShape(18.dp)
                                        ),
                                    contentAlignment = Alignment.Center
                                ) {
                                    when {
                                        videoUrl.isBlank() -> {
                                            Text(
                                                text = "Esta lección no tiene video asignado.",
                                                modifier = Modifier.padding(16.dp),
                                                style = MaterialTheme.typography.bodyMedium
                                            )
                                        }

                                        isYoutube -> {
                                            YoutubePlayerBlock(
                                                videoUrl = videoUrl,
                                                onOpenExternal = {
                                                    val normalUrl = youtubeNormalUrl(videoUrl)
                                                    val intent = Intent(
                                                        Intent.ACTION_VIEW,
                                                        normalUrl.toUri()
                                                    )
                                                    context.startActivity(intent)
                                                }
                                            )
                                        }

                                        else -> {
                                            NativeMedia3Player(videoUrl = videoUrl)
                                        }
                                    }
                                }

                                Spacer(modifier = Modifier.height(16.dp))

                                Row(
                                    verticalAlignment = Alignment.CenterVertically
                                ) {
                                    Icon(
                                        imageVector = if (isYoutube) {
                                            Icons.Default.PlayCircle
                                        } else {
                                            Icons.Default.CheckCircle
                                        },
                                        contentDescription = null,
                                        tint = MaterialTheme.colorScheme.primary
                                    )

                                    Spacer(modifier = Modifier.width(8.dp))

                                    Text(
                                        text = when {
                                            videoUrl.isBlank() -> "Video no disponible"
                                            isYoutube -> "Modo de reproducción: YouTube embebido"
                                            else -> "Modo de reproducción: reproductor nativo"
                                        },
                                        style = MaterialTheme.typography.bodySmall,
                                        color = MaterialTheme.colorScheme.onSurface.copy(alpha = 0.70f)
                                    )
                                }

                                if (isYoutube && videoUrl.isNotBlank()) {
                                    Spacer(modifier = Modifier.height(10.dp))

                                    OutlinedButton(
                                        onClick = {
                                            val normalUrl = youtubeNormalUrl(videoUrl)
                                            val intent = Intent(
                                                Intent.ACTION_VIEW,
                                                normalUrl.toUri()
                                            )
                                            context.startActivity(intent)
                                        },
                                        modifier = Modifier.fillMaxWidth(),
                                        shape = RoundedCornerShape(16.dp)
                                    ) {
                                        Icon(
                                            imageVector = Icons.Default.OpenInNew,
                                            contentDescription = null
                                        )

                                        Spacer(modifier = Modifier.width(8.dp))

                                        Text("Abrir video en YouTube")
                                    }
                                }

                                Spacer(modifier = Modifier.height(12.dp))

                                Text(
                                    text = lesson.content ?: "Sin contenido adicional.",
                                    style = MaterialTheme.typography.bodyMedium
                                )

                                Spacer(modifier = Modifier.height(18.dp))

                                if (lesson.is_completed) {
                                    OutlinedButton(
                                        onClick = {
                                            if (nextLesson != null) {
                                                onNextLesson(nextLesson.id.toInt())
                                            } else {
                                                onFinishCourse()
                                            }
                                        },
                                        modifier = Modifier.fillMaxWidth(),
                                        shape = RoundedCornerShape(16.dp)
                                    ) {
                                        Text(
                                            text = if (nextLesson != null) {
                                                "Ir a la siguiente lección"
                                            } else {
                                                "Ir a la reseña final"
                                            }
                                        )
                                    }
                                } else {
                                    Button(
                                        onClick = {
                                            viewModel.completeLesson(
                                                courseId = courseId.toLong(),
                                                lessonId = lessonId.toLong()
                                            ) { response ->
                                                if (response.completed_course) {
                                                    onFinishCourse()
                                                } else if (response.next_lesson != null) {
                                                    onNextLesson(response.next_lesson.id.toInt())
                                                }
                                            }
                                        },
                                        enabled = !uiState.isCompleting,
                                        modifier = Modifier.fillMaxWidth(),
                                        shape = RoundedCornerShape(16.dp)
                                    ) {
                                        if (uiState.isCompleting) {
                                            CircularProgressIndicator(
                                                strokeWidth = 2.dp,
                                                modifier = Modifier.height(22.dp)
                                            )
                                        } else {
                                            Icon(
                                                imageVector = Icons.Default.CheckCircle,
                                                contentDescription = null
                                            )

                                            Spacer(modifier = Modifier.width(8.dp))

                                            Text("Marcar lección como completada")
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    }
}

@Composable
private fun YoutubePlayerBlock(
    videoUrl: String,
    onOpenExternal: () -> Unit
) {
    val html = remember(videoUrl) {
        youtubeHtml(videoUrl)
    }

    AndroidView(
        modifier = Modifier.fillMaxSize(),
        factory = { context ->
            WebView(context).apply {
                setLayerType(View.LAYER_TYPE_HARDWARE, null)

                webViewClient = object : WebViewClient() {
                    override fun shouldOverrideUrlLoading(
                        view: WebView?,
                        request: WebResourceRequest?
                    ): Boolean {
                        return false
                    }
                }

                webChromeClient = WebChromeClient()

                CookieManager.getInstance().setAcceptCookie(true)
                CookieManager.getInstance().setAcceptThirdPartyCookies(this, true)

                settings.javaScriptEnabled = true
                settings.domStorageEnabled = true
                settings.databaseEnabled = true
                settings.loadsImagesAutomatically = true
                settings.mediaPlaybackRequiresUserGesture = false
                settings.mixedContentMode = WebSettings.MIXED_CONTENT_ALWAYS_ALLOW
                settings.allowFileAccess = true
                settings.allowContentAccess = true
                settings.javaScriptCanOpenWindowsAutomatically = true
                settings.loadWithOverviewMode = true
                settings.useWideViewPort = true
                settings.cacheMode = WebSettings.LOAD_NO_CACHE
                settings.pluginState = WebSettings.PluginState.ON
                settings.userAgentString =
                    "Mozilla/5.0 (Linux; Android 10) AppleWebKit/537.36 " +
                            "(KHTML, like Gecko) Chrome/120.0.0.0 Mobile Safari/537.36"

                clearCache(true)
                clearHistory()

                loadDataWithBaseURL(
                    "https://www.youtube.com",
                    html,
                    "text/html",
                    "UTF-8",
                    null
                )
            }
        },
        update = { webView ->
            webView.loadDataWithBaseURL(
                "https://www.youtube.com",
                html,
                "text/html",
                "UTF-8",
                null
            )
        }
    )
}

@Composable
private fun NativeMedia3Player(videoUrl: String) {
    val context = LocalContext.current

    val player = remember(videoUrl) {
        ExoPlayer.Builder(context).build().apply {
            setMediaItem(MediaItem.fromUri(videoUrl))
            prepare()
            playWhenReady = false
        }
    }

    DisposableEffect(player) {
        onDispose {
            player.release()
        }
    }

    AndroidView(
        modifier = Modifier.fillMaxSize(),
        factory = { ctx ->
            PlayerView(ctx).apply {
                this.player = player
                useController = true
            }
        },
        update = { view ->
            view.player = player
        }
    )
}

private fun isYoutubeUrl(url: String): Boolean {
    val value = url.lowercase().trim()

    return value.contains("youtube.com/embed/") ||
            value.contains("youtu.be/") ||
            value.contains("youtube.com/watch") ||
            value.contains("youtube.com/shorts/")
}

private fun youtubeVideoId(originalUrl: String): String {
    val url = originalUrl.trim()

    if (url.contains("youtube.com/embed/")) {
        return url.substringAfter("youtube.com/embed/")
            .substringBefore("?")
            .substringBefore("&")
            .substringBefore("/")
            .trim()
    }

    return try {
        when {
            url.contains("youtu.be/") -> {
                url.substringAfter("youtu.be/")
                    .substringBefore("?")
                    .substringBefore("&")
                    .substringBefore("/")
                    .trim()
            }

            url.contains("youtube.com/watch") -> {
                Uri.parse(url).getQueryParameter("v").orEmpty()
            }

            url.contains("youtube.com/shorts/") -> {
                url.substringAfter("youtube.com/shorts/")
                    .substringBefore("?")
                    .substringBefore("&")
                    .substringBefore("/")
                    .trim()
            }

            else -> ""
        }
    } catch (e: Exception) {
        ""
    }
}

private fun youtubeEmbedUrl(originalUrl: String): String {
    val videoId = youtubeVideoId(originalUrl)

    return if (videoId.isNotBlank()) {
        "https://www.youtube.com/embed/$videoId?playsinline=1&rel=0&modestbranding=1&enablejsapi=1"
    } else {
        originalUrl.trim()
    }
}

private fun youtubeNormalUrl(originalUrl: String): String {
    val videoId = youtubeVideoId(originalUrl)

    return if (videoId.isNotBlank()) {
        "https://www.youtube.com/watch?v=$videoId"
    } else {
        originalUrl.trim()
    }
}

private fun youtubeHtml(videoUrl: String): String {
    val embedUrl = youtubeEmbedUrl(videoUrl)

    return """
        <!DOCTYPE html>
        <html>
        <head>
            <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
            <style>
                * {
                    box-sizing: border-box;
                }

                html, body {
                    margin: 0;
                    padding: 0;
                    width: 100%;
                    height: 100%;
                    background-color: #000000;
                    overflow: hidden;
                }

                .video-container {
                    position: relative;
                    width: 100%;
                    height: 100vh;
                    background-color: #000000;
                }

                iframe {
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    border: none;
                    background-color: #000000;
                }

                .fallback {
                    position: absolute;
                    bottom: 8px;
                    left: 8px;
                    right: 8px;
                    color: white;
                    font-family: Arial, sans-serif;
                    font-size: 12px;
                    opacity: 0.75;
                    text-align: center;
                }
            </style>
        </head>
        <body>
            <div class="video-container">
                <iframe
                    src="$embedUrl"
                    title="YouTube video player"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen>
                </iframe>
            </div>
        </body>
        </html>
    """.trimIndent()
}