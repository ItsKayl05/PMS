<template>
  <q-page class="q-pa-md">
    <div class="row items-center q-mb-lg">
      <q-btn flat round dense icon="arrow_back" @click="goBack" />
      <h4 class="q-ma-none q-ml-md">Task Board</h4>
    </div>

    <!-- Kanban Board -->
    <div class="row q-col-gutter-md">
      <div 
        v-for="column in columns" 
        :key="column.status" 
        class="col-xs-12 col-sm-6 col-md-3"
      >
        <q-card flat bordered>
          <q-card-section class="bg-grey-2">
            <div class="text-h6">{{ column.label }}</div>
            <div class="text-caption">{{ getTasksForStatus(column.status).length }} tasks</div>
          </q-card-section>

          <q-card-section 
            class="q-pa-md" 
            style="min-height: 400px; background: #f5f5f5;"
            @dragover.prevent
            @drop="handleDrop($event, column.status)"
          >
            <div 
              v-for="task in getTasksForStatus(column.status)" 
              :key="task.id"
              draggable
              @dragstart="handleDragStart($event, task)"
              class="q-mb-sm cursor-move"
            >
              <q-card 
                flat 
                bordered
                class="hover-shadow"
                @click="navigateToTask(task)"
              >
                <q-card-section class="q-pa-md">
                  <div class="text-weight-bold">{{ task.title }}</div>
                  <div class="text-caption q-mt-sm">{{ task.description }}</div>
                  
                  <div class="q-mt-md row items-center">
                    <q-chip 
                      :color="getPriorityColor(task.priority)" 
                      text-color="white"
                      size="sm"
                    >
                      {{ task.priority }}
                    </q-chip>
                    <q-space />
                    <q-chip 
                      v-if="task.story_points"
                      color="primary" 
                      text-color="white"
                      size="sm"
                    >
                      {{ task.story_points }} pts
                    </q-chip>
                  </div>

                  <div v-if="task.assignee" class="q-mt-md">
                    <q-avatar 
                      :name="task.assignee.name" 
                      color="primary" 
                      text-color="white"
                      size="32px"
                    />
                    <span class="q-ml-sm">{{ task.assignee.name }}</span>
                  </div>

                  <div v-if="task.due_date" class="q-mt-md text-caption">
                    <q-icon name="event" size="xs" />
                    {{ formatDate(task.due_date) }}
                  </div>
                </q-card-section>
              </q-card>
            </div>

            <div v-if="getTasksForStatus(column.status).length === 0" class="text-center text-grey">
              <p>No tasks</p>
            </div>
          </q-card-section>
        </q-card>
      </div>
    </div>
  </q-page>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { api } from 'src/api/client'

const router = useRouter()
const route = useRoute()

const tasks = ref([])
const draggedTask = ref(null)

const columns = ref([
  { status: 'todo', label: 'To Do' },
  { status: 'in_progress', label: 'In Progress' },
  { status: 'review', label: 'Review' },
  { status: 'done', label: 'Done' }
])

onMounted(async () => {
  await fetchTasks()
})

const fetchTasks = async () => {
  try {
    const response = await api.get(`/projects/${route.params.id}/tasks`)
    tasks.value = response.data.data || response.data
  } catch (error) {
    console.error('Failed to fetch tasks:', error)
  }
}

const getTasksForStatus = (status) => {
  return tasks.value.filter(task => task.status === status)
}

const handleDragStart = (event, task) => {
  draggedTask.value = task
  event.dataTransfer.effectAllowed = 'move'
}

const handleDrop = async (event, newStatus) => {
  event.preventDefault()
  if (draggedTask.value && draggedTask.value.status !== newStatus) {
    draggedTask.value.status = newStatus
    try {
      await api.patch(
        `/projects/${route.params.id}/tasks/${draggedTask.value.id}`,
        { status: newStatus }
      )
    } catch (error) {
      console.error('Failed to update task status:', error)
      await fetchTasks()
    }
  }
  draggedTask.value = null
}

const navigateToTask = (task) => {
  router.push({ 
    name: 'task-detail', 
    params: { projectId: route.params.id, taskId: task.id } 
  })
}

const goBack = () => {
  router.back()
}

const getPriorityColor = (priority) => {
  const colors = {
    low: 'info',
    medium: 'warning',
    high: 'orange',
    critical: 'negative'
  }
  return colors[priority] || 'grey'
}

const formatDate = (date) => {
  return new Date(date).toLocaleDateString()
}
</script>

<style scoped>
.hover-shadow:hover {
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
}
</style>
