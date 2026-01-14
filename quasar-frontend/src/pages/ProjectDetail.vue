<template>
  <q-page class="q-pa-md">
    <div class="row items-center q-mb-lg">
      <q-btn flat round dense icon="arrow_back" @click="goBack" />
      <h4 v-if="project" class="q-ma-none q-ml-md">{{ project.name }}</h4>
      <q-space />
      <q-btn color="primary" label="Add Task" icon="add" @click="showTaskForm = true" />
    </div>

    <div v-if="project" class="q-mb-lg">
      <q-card>
        <q-card-section>
          <div class="text-subtitle2">Description</div>
          <p>{{ project.description || 'No description' }}</p>
        </q-card-section>
        <q-card-section class="q-pt-none">
          <q-chip 
            :color="getStatusColor(project.status)" 
            text-color="white"
          >
            {{ project.status }}
          </q-chip>
        </q-card-section>
      </q-card>
    </div>

    <!-- Add Task Form -->
    <q-dialog v-model="showTaskForm" persistent>
      <q-card style="min-width: 400px">
        <q-card-section>
          <div class="text-h6">Create New Task</div>
        </q-card-section>

        <q-card-section class="q-pt-none">
          <q-input 
            v-model="newTask.title" 
            label="Task Title" 
            outlined 
            dense 
            class="q-mb-md"
          />
          <q-input 
            v-model="newTask.description" 
            label="Description" 
            outlined 
            dense 
            type="textarea"
            class="q-mb-md"
          />
          <q-select 
            v-model="newTask.priority" 
            :options="['low', 'medium', 'high', 'critical']"
            label="Priority"
            outlined
            dense
            class="q-mb-md"
          />
          <q-input 
            v-model="newTask.due_date" 
            label="Due Date" 
            outlined 
            dense 
            type="date"
            class="q-mb-md"
          />
        </q-card-section>

        <q-card-actions align="right">
          <q-btn flat label="Cancel" @click="showTaskForm = false" />
          <q-btn flat label="Create" color="primary" @click="createTask" />
        </q-card-actions>
      </q-card>
    </q-dialog>

    <!-- Tasks Table -->
    <q-card>
      <q-table
        :rows="tasks"
        :columns="columns"
        row-key="id"
        flat
        bordered
        @row-click="onRowClick"
      >
        <template v-slot:body-cell-status="props">
          <q-td :props="props">
            <q-select 
              v-model="props.row.status" 
              :options="['todo', 'in_progress', 'review', 'done']"
              dense
              outlined
              size="sm"
              @update:model-value="updateTask(props.row)"
            />
          </q-td>
        </template>

        <template v-slot:body-cell-priority="props">
          <q-td :props="props">
            <q-chip 
              :color="getPriorityColor(props.row.priority)" 
              text-color="white"
              size="sm"
            >
              {{ props.row.priority }}
            </q-chip>
          </q-td>
        </template>

        <template v-slot:body-cell-actions="props">
          <q-td :props="props">
            <q-btn 
              flat 
              dense 
              icon="edit" 
              @click.stop="editTask(props.row)"
            />
            <q-btn 
              flat 
              dense 
              icon="delete" 
              @click.stop="deleteTask(props.row.id)"
            />
          </q-td>
        </template>
      </q-table>
    </q-card>
  </q-page>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { api } from 'src/api/client'

const router = useRouter()
const route = useRoute()

const project = ref(null)
const tasks = ref([])
const showTaskForm = ref(false)
const newTask = ref({
  title: '',
  description: '',
  priority: 'medium',
  due_date: null
})

const columns = [
  { name: 'title', align: 'left', label: 'Title', field: 'title' },
  { name: 'status', align: 'left', label: 'Status', field: 'status' },
  { name: 'priority', align: 'left', label: 'Priority', field: 'priority' },
  { name: 'due_date', align: 'left', label: 'Due Date', field: 'due_date' },
  { name: 'actions', align: 'center', label: 'Actions' }
]

onMounted(async () => {
  await fetchProject()
  await fetchTasks()
})

const fetchProject = async () => {
  try {
    const response = await api.get(`/projects/${route.params.id}`)
    project.value = response.data
  } catch (error) {
    console.error('Failed to fetch project:', error)
  }
}

const fetchTasks = async () => {
  try {
    const response = await api.get(`/projects/${route.params.id}/tasks`)
    tasks.value = response.data.data || response.data
  } catch (error) {
    console.error('Failed to fetch tasks:', error)
  }
}

const createTask = async () => {
  try {
    await api.post(`/projects/${route.params.id}/tasks`, newTask.value)
    showTaskForm.value = false
    newTask.value = { title: '', description: '', priority: 'medium', due_date: null }
    await fetchTasks()
  } catch (error) {
    console.error('Failed to create task:', error)
  }
}

const updateTask = async (task) => {
  try {
    await api.patch(`/projects/${route.params.id}/tasks/${task.id}`, {
      status: task.status
    })
  } catch (error) {
    console.error('Failed to update task:', error)
  }
}

const editTask = (task) => {
  router.push({ name: 'task-detail', params: { projectId: route.params.id, taskId: task.id } })
}

const deleteTask = async (taskId) => {
  if (confirm('Are you sure you want to delete this task?')) {
    try {
      await api.delete(`/projects/${route.params.id}/tasks/${taskId}`)
      await fetchTasks()
    } catch (error) {
      console.error('Failed to delete task:', error)
    }
  }
}

const goBack = () => {
  router.back()
}

const getStatusColor = (status) => {
  const colors = {
    active: 'positive',
    completed: 'info',
    archived: 'grey'
  }
  return colors[status] || 'grey'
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
</script>
