package com.example.udemi.viewmodel

import android.app.Application
import androidx.lifecycle.AndroidViewModel
import androidx.lifecycle.viewModelScope
import com.example.udemi.data.remote.RetrofitProvider
import com.example.udemi.data.remote.dto.CourseDetailDto
import com.example.udemi.data.repository.CourseRepository
import kotlinx.coroutines.flow.MutableStateFlow
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.asStateFlow
import kotlinx.coroutines.launch

data class CourseDetailUiState(
    val isLoading: Boolean = false,
    val course: CourseDetailDto? = null,
    val error: String? = null
)

class CourseDetailViewModel(application: Application) : AndroidViewModel(application) {

    private val repository = CourseRepository(RetrofitProvider.api)

    private val _uiState = MutableStateFlow(CourseDetailUiState(isLoading = true))
    val uiState: StateFlow<CourseDetailUiState> = _uiState.asStateFlow()

    private var lastLoadedCourseId: Long? = null

    fun loadCourse(courseId: Long, forceReload: Boolean = false) {
        if (!forceReload && lastLoadedCourseId == courseId && _uiState.value.course != null) return

        lastLoadedCourseId = courseId

        viewModelScope.launch {
            _uiState.value = CourseDetailUiState(isLoading = true)

            val result = repository.getCourseDetail(courseId)

            _uiState.value = if (result.isSuccess) {
                CourseDetailUiState(
                    isLoading = false,
                    course = result.getOrNull()
                )
            } else {
                CourseDetailUiState(
                    isLoading = false,
                    error = result.exceptionOrNull()?.message ?: "No se pudo cargar el detalle"
                )
            }
        }
    }
}