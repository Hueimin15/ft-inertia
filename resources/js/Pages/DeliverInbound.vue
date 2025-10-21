<template>
  <div class="req-wrap">
    <aside class="sidebar">
      <button class="side-btn" :class="{ active: activeTab === 'stationery' }" @click="switchTab('stationery')">文具</button>
      <button class="side-btn" :class="{ active: activeTab === 'sewing' }"     @click="switchTab('sewing')">針車零件</button>
      <button class="side-btn" :class="{ active: activeTab === 'ppe' }"        @click="switchTab('ppe')">防護具</button>
    </aside>

    <section class="card">
      <!-- 文具 -->
      <template v-if="activeTab === 'stationery'">
        <div class="card-title-row">
          <h2 class="card-title">文具入貨</h2>
          <div class="title-actions">
            <button class="btn-outline" @click="() => stationFile?.click()">匯入 Excel</button>
            <input ref="stationFile" type="file" accept=".xlsx,.xls,.csv" class="hidden-file" />
          </div>
        </div>

        <div class="lines">
          <div v-for="(row, idx) in stRows" :key="row.id" class="line-row">
            <div class="line-head">
              <div class="title">入貨 #{{ idx + 1 }}</div>
              <div class="line-actions">
                <button type="button" class="btn-ghost" :disabled="stRows.length===1" @click="stRemove(idx)">刪除</button>
              </div>
            </div>

            <div class="line-body">
              <div class="line-fields">
                <div class="form-control small">
                  <label>入庫時間</label>
                  <input type="datetime-local" v-model="row.datetime" required />
                </div>

                <div class="form-control small">
                  <label>類別</label>
                  <select v-model="row.category" @change="stOnCategory(row)" required>
                    <option value="" disabled>請選擇</option>
                    <option v-for="c in stCategories" :key="c" :value="c">{{ c }}</option>
                  </select>
                </div>

                <div class="form-control">
                  <label>品項</label>
                  <template v-if="stItemOptions(row).length">
                    <select v-model="row.item" @change="stOnItem(row)" :disabled="!row.category" required>
                      <option value="" disabled>請選擇</option>
                      <option v-for="it in stItemOptions(row)" :key="it" :value="it">{{ it }}</option>
                    </select>
                  </template>
                  <template v-else>
                    <input type="text" v-model.trim="row.item" :disabled="!row.category" required />
                  </template>
                </div>

                <div class="form-control small">
                  <label>規格/尺寸</label>
                  <template v-if="stSizeOptions(row).length">
                    <select v-model="row.size" :disabled="!row.item" required>
                      <option value="" disabled>請選擇</option>
                      <option v-for="s in stSizeOptions(row)" :key="s" :value="s">{{ s }}</option>
                    </select>
                  </template>
                  <template v-else>
                    <input type="text" v-model.trim="row.size" :disabled="!row.item" required />
                  </template>
                </div>

                <div class="form-control xsmall">
                  <label>數量</label>
                  <input v-model.number="row.qty" type="number" min="1" required />
                </div>
              </div>

              <div class="preview">
                <img :src="stPreview(row)" alt="預覽" />
                <div class="cap">{{ row.item || '尚未選擇' }}</div>
              </div>
            </div>
          </div>
        </div>

        <div class="actions">
          <button class="btn-secondary" @click="stAdd">＋ 新增一筆</button>
          <button class="btn-primary"   @click="stSubmit">送出入貨</button>
        </div>
      </template>

      <!-- 針車零件 -->
      <template v-if="activeTab === 'sewing'">
        <div class="card-title-row">
          <h2 class="card-title">針車零件入貨</h2>
          <div class="title-actions">
            <button class="btn-outline" @click="() => sewFile?.click()">匯入 Excel</button>
            <input ref="sewFile" type="file" accept=".xlsx,.xls,.csv" class="hidden-file" />
          </div>
        </div>

        <div class="lines">
          <div v-for="(row, idx) in sewRows" :key="row.id" class="line-row">
            <div class="line-head">
              <div class="title">入貨 #{{ idx + 1 }}</div>
              <div class="line-actions">
                <button class="btn-ghost" :disabled="sewRows.length===1" @click="sewRemove(idx)">刪除</button>
              </div>
            </div>

            <div class="line-body">
              <div class="line-fields">
                <div class="form-control small">
                  <label>入庫時間</label>
                  <input type="datetime-local" v-model="row.datetime" required />
                </div>

                <div class="form-control small">
                  <label>類別</label>
                  <select v-model="row.category" @change="sewOnCategory(row)" required>
                    <option value="" disabled>請選擇</option>
                    <option v-for="c in sewCategories" :key="c" :value="c">{{ c }}</option>
                  </select>
                </div>

                <div class="form-control">
                  <label>品項</label>
                  <template v-if="row.category === '_1.大釜類'">
                    <select v-model="row.item" @change="sewOnItem(row)" :disabled="!row.category" required>
                      <option value="" disabled>請選擇</option>
                      <option v-for="it in sewItemsByCategory['_1.大釜類']" :key="it" :value="it">{{ it }}</option>
                    </select>
                  </template>
                  <template v-else>
                    <input type="text" v-model.trim="row.item" :disabled="!row.category" required />
                  </template>
                </div>

                <div class="form-control small">
                  <label>規格/尺寸</label>
                  <template v-if="sewSpecOptions(row).length">
                    <select v-model="row.size" :disabled="!row.item" required>
                      <option value="" disabled>請選擇</option>
                      <option v-for="s in sewSpecOptions(row)" :key="s" :value="s">{{ s }}</option>
                    </select>
                  </template>
                  <template v-else>
                    <input type="text" v-model.trim="row.size" :disabled="!row.item" required />
                  </template>
                </div>

                <div class="form-control xsmall">
                  <label>數量</label>
                  <input type="number" min="1" v-model.number="row.qty" required />
                </div>
              </div>

              <div class="preview">
                <img :src="SEWING_PLACEHOLDER" alt="預覽" />
                <div class="cap">{{ row.item || '尚未填寫' }}</div>
              </div>
            </div>
          </div>
        </div>

        <div class="actions">
          <button class="btn-secondary" @click="sewAdd">＋ 新增一筆</button>
          <button class="btn-primary"   @click="sewSubmit">送出入貨</button>
        </div>
      </template>

      <!-- 防護具 -->
      <template v-if="activeTab === 'ppe'">
        <div class="card-title-row">
          <h2 class="card-title">防護具入貨</h2>
          <div class="title-actions">
            <button class="btn-outline" @click="() => ppeFile?.click()">匯入 Excel</button>
            <input ref="ppeFile" type="file" accept=".xlsx,.xls,.csv" class="hidden-file" />
          </div>
        </div>

        <div class="lines">
          <div v-for="(row, idx) in ppeRows" :key="row.id" class="line-row">
            <div class="line-head">
              <div class="title">入貨 #{{ idx + 1 }}</div>
              <div class="line-actions">
                <button class="btn-ghost" :disabled="ppeRows.length===1" @click="ppeRemove(idx)">刪除</button>
              </div>
            </div>

            <div class="line-body">
              <div class="line-fields">
                <div class="form-control">
                  <label>入庫時間</label>
                  <input type="datetime-local" v-model="row.datetime" required />
                </div>

                <div class="form-control">
                  <label>類別</label>
                  <select v-model="row.category" @change="ppeOnCategory(row)" required>
                    <option value="" disabled>請選擇</option>
                    <option v-for="c in ppeCategories" :key="c" :value="c">{{ c }}</option>
                  </select>
                </div>

                <div class="form-control">
                  <label>品項</label>
                  <select v-model="row.item" @change="ppeOnItem(row)" :disabled="!row.category" required>
                    <option value="" disabled>請選擇</option>
                    <option v-for="it in (ppeItemsByCategory[row.category] ?? [])" :key="it" :value="it">{{ it }}</option>
                  </select>
                </div>

                <div class="form-control">
                  <label>規格/尺寸</label>
                  <template v-if="(ppeSizesByItem[row.item] ?? []).length">
                    <select v-model="row.size" :disabled="!row.item" required>
                      <option value="" disabled>請選擇</option>
                      <option v-for="s in ppeSizesByItem[row.item]" :key="s" :value="s">{{ s }}</option>
                    </select>
                  </template>
                  <template v-else>
                    <select v-model="row.size" :disabled="!row.item" required>
                      <option value="單一尺寸">單一尺寸</option>
                    </select>
                  </template>
                </div>

                <div class="form-control xsmall">
                  <label>數量</label>
                  <input type="number" min="1" v-model.number="row.qty" required />
                </div>
              </div>

              <div class="preview">
                <img :src="ppePreview(row)" alt="預覽" />
                <div class="cap">{{ row.item || '尚未選擇' }}</div>
              </div>
            </div>
          </div>
        </div>

        <div class="actions">
          <button class="btn-secondary" @click="ppeAdd">＋ 新增一筆</button>
          <button class="btn-primary"   @click="ppeSubmit">送出入貨</button>
        </div>
      </template>
    </section>
  </div>
</template>

<script setup lang="ts">
import { reactive, ref, onMounted } from 'vue'
import { router, usePage } from '@inertiajs/vue3'
import StaffLayout from '@/Layouts/StaffLayout.vue'
defineOptions({ layout: StaffLayout })

type Tab = 'stationery' | 'sewing' | 'ppe'
const props = defineProps<{ presetTab?: Tab }>()
const page = usePage()
const getQuery = () => new URLSearchParams(page.url.split('?')[1] || '')
const getTabFromUrl = (): Tab | null => {
  const t = getQuery().get('tab') as Tab | null
  return t && ['stationery','sewing','ppe'].includes(t) ? t : null
}
const activeTab = ref<Tab>('stationery')
onMounted(() => {
  activeTab.value = props.presetTab ?? getTabFromUrl() ?? 'stationery'
})
function switchTab(tab: Tab) {
  activeTab.value = tab
  const base = page.url.split('?')[0]
  const next = `${base}?tab=${tab}`
  router.visit(next, { preserveScroll: true, preserveState: true, replace: true })
}

const nowLocal = () => {
  const d = new Date()
  d.setMinutes(d.getMinutes() - d.getTimezoneOffset())
  return d.toISOString().slice(0, 16)
}

/** ===== 文具 ===== */
type StRow = { id: string; datetime: string; category: string; item: string; size: string; qty: number }
const uid = () => (globalThis.crypto as any)?.randomUUID?.() ?? String(Date.now() + Math.random())
const stRows = reactive<StRow[]>([{ id: uid(), datetime: nowLocal(), category: '', item: '', size: '', qty: 1 }])
const stAdd    = () => stRows.push({ id: uid(), datetime: nowLocal(), category: '', item: '', size: '', qty: 1 })
const stRemove = (i: number) => { if (stRows.length > 1) stRows.splice(i, 1) }

const stCategories = ['筆類','紙類','標籤類','工具類','墨水_碳粉匣類','其他類','表單類']
const itemsByCategory: Record<string,string[]> = {
  筆類: ['_1_原子筆','_2_奇異筆','_3_白板筆','_4_可更換卡水白板筆','_5_白板筆卡水','_6_油漆筆','_7_鉛筆',
       '_8_螢光筆','_9_秘書原子筆蕊','_10_摩擦筆蕊','_10_摩擦筆','_11_鉛筆蕊','_12_蠟筆',
       '_13_毛筆','_14_圭毛筆','_15_銀筆','_16_水解筆_欣欣','_16_水解筆_唐德_A13','_17_水彩筆',
       '_18_油畫筆','_19_細簽字筆','_20_單頭細字筆_油性_NO.600','_21_單頭超細細字筆_NO.800','_21_環保記號筆',
       '_22_水性銀筆','_23_水性銀筆心','_24_鋼珠筆_0.7mm_UM170','_45_奇異筆補充液','_46_白板筆補充液','_78_切割機鋼珠筆'],
}
const sizesByItem: Record<string,string[]> = {
  "_1_原子筆": ["紅","藍","黑"], "_2_奇異筆": ["紅","藍","黑"], "_3_白板筆": ["紅","藍","黑"],
  "_4_可更換卡水白板筆": ["紅","藍","黑"], "_5_白板筆卡水": ["紅","藍","黑"], "_6_油漆筆": ["白","紅","黑","黃"],
  "_7_鉛筆": ["2B","6B","HB"], "_8_螢光筆": ["綠","藍","紅","黃","橘"], "_9_秘書原子筆蕊": ["藍"],
  "_10_摩擦筆蕊": ["藍","紅"], "_10_摩擦筆": ["Frixion Ball 0.7"], "_11_鉛筆蕊": ["2B","HB"],
  "_12_蠟筆": ["紅","藍","綠","白","黃"], "_13_毛筆": ["小楷"], "_14_圭毛筆": ["小狼圭天成16#","馬可威AR2000","AR290"],
  "_15_銀筆": ["油性"], "_16_水解筆_欣欣": ["粉紅","白","藍"], "_16_水解筆_唐德_A13": ["粉紅/塑膠筆頭","粉紅/壓克力筆頭"],
  "_17_水彩筆": ["#6","#8","#12","#20"], "_18_油畫筆": ["#5","#7","#8","#9","#10","#12","#16","#18"],
  "_19_細簽字筆": ["V5-黑","V5-紅"], "_20_單頭細字筆_油性_NO.600": ["紅","藍","黑"], "_21_單頭超細細字筆_NO.800": ["黑"],
  "_21_環保記號筆": ["-"], "_22_水性銀筆": ["白"], "_23_水性銀筆心": ["-"], "_24_鋼珠筆_0.7mm_UM170": ["紅","橘"],
  "_45_奇異筆補充液": ["紅","藍","黑"], "_46_白板筆補充液": ["紅","藍","黑"], "_78_切割機鋼珠筆": ["CS-3910201","KB700-BK"],
}
const ITEM_IMAGES: Record<string,string> = {
  "_1_原子筆": new URL("@/assets/items/_1_原子筆.jpg", import.meta.url).href,
  "_2_奇異筆": new URL("@/assets/items/_2_奇異筆.jpg", import.meta.url).href,
  "_3_白板筆": new URL("@/assets/items/_3_白板筆.png", import.meta.url).href,
}
const PLACEHOLDER = new URL("@/assets/items/placeholder.png", import.meta.url).href

function stItemOptions(row: StRow) { return itemsByCategory[row.category] ?? [] }
function stSizeOptions(row: StRow) { return sizesByItem[row.item] ?? [] }
function stOnCategory(row: StRow){ row.item=''; row.size='' }
function stOnItem(row: StRow)    { row.size = stSizeOptions(row)[0] ?? '' }
function stPreview(row: StRow)   { return ITEM_IMAGES[row.item] ?? PLACEHOLDER }

function stSubmit(){
  const invalid = stRows.some(r => !r.datetime || !r.category || !r.item || !r.size || !r.qty)
  if(invalid){ alert('文具入貨：每一筆都需完整（入庫時間 / 類別 / 名稱 / 尺寸 / 數量）'); return }
  const payload = { type:'inbound-stationery', submittedAt:new Date().toISOString(), rows: stRows.map(r => ({...r})) }
  console.table(payload.rows)
  alert('文具入貨送出')
  stRows.splice(0, stRows.length, { id: uid(), datetime: nowLocal(), category:'', item:'', size:'', qty:1 })
}

/** ===== 針車 ===== */
type SewRow = { id:string; datetime:string; category:string; item:string; size:string; qty:number }
const sewRows = reactive<SewRow[]>([{ id: uid(), datetime: nowLocal(), category:'', item:'', size:'', qty:1 }])
const sewAdd = () => sewRows.push({ id: uid(), datetime: nowLocal(), category:'', item:'', size:'', qty:1 })
const sewRemove = (i:number) => { if(sewRows.length>1) sewRows.splice(i,1) }

const sewCategories = [
  "_1.大釜類","_2.梭殼_梭子類","_3.針版類","_4.九齒類","_5.布押類","_6.牛角類",
  "_7.螺絲類","_8.切刀類","_9.輪錢類","_10.調壓器類","_11.天祥_針柱類","_12.齒輪類","_13.其他類","_14.車針類",
]
const sewItemsByCategory: Record<string,string[]> = {
  "_1.大釜類":[ "_1_1單針大釜","_1_2大釜","_1_3大釜","_1_4大釜","_1_5大釜","_1_6大釜","_1_7高頭車大釜","_1_8高頭車大釜" ],
}
const sewSpecsByItem: Record<string,string[]> = {
  "_1_1單針大釜":["HSH 7.94BTR","單針平車 189"],
  "_1_2大釜":["JUKI 1246 HPF_490(6)TR_CP6梭床","高頭單針螺拉車自動切線"],
  "_1_3大釜":["PFAFF91_119386_91","高頭單針螺拉車_491"],
  "_1_4大釜":["JUKI 1290","萬諾車_JUKI_1290"],
  "_1_5大釜":["50210140010","四頭刺繡機_TAJIMA"],
  "_1_6大釜":["651","萬諾車_651_兄弟牌"],
  "_1_7高頭車大釜":["380B","高頭滾邊車"],
  "_1_8高頭車大釜":["AB6100_0A","高頭雙針螺拉車CS_6112BT"],
}
const SEWING_PLACEHOLDER = new URL("@/assets/items/placeholder.png", import.meta.url).href

function sewOnCategory(row:SewRow){ row.item=''; row.size='' }
function sewOnItem(row:SewRow){ row.size = sewSpecsByItem[row.item]?.[0] ?? '' }
function sewSpecOptions(row:SewRow){ return sewSpecsByItem[row.item] ?? [] }

function sewSubmit(){
  const invalid = sewRows.some(r => !r.datetime || !r.category || !r.item || !r.size || !r.qty)
  if(invalid){ alert('針車零件入貨：每一筆都需完整（入庫時間 / 類別 / 名稱 / 規格 / 數量）'); return }
  const payload = { type:'inbound-sewing', submittedAt:new Date().toISOString(), rows: sewRows.map(r => ({...r})) }
  console.table(payload.rows)
  alert('針車零件入貨送出')
  sewRows.splice(0, sewRows.length, { id: uid(), datetime: nowLocal(), category:'', item:'', size:'', qty:1 })
}

/** ===== 防護具 ===== */
type PpeRow = { id:number; datetime:string; category:string; item:string; size:string; qty:number }
let ppeId = 1
const ppeRows = reactive<PpeRow[]>([{ id: ppeId++, datetime: nowLocal(), category:'', item:'', size:'', qty:1 }])
const ppeAdd = () => ppeRows.push({ id: ppeId++, datetime: nowLocal(), category:'', item:'', size:'', qty:1 })
const ppeRemove = (i:number) => { if(ppeRows.length>1) ppeRows.splice(i,1) }

const ppeCategories = ['頭部防護具','面部防護具','耳部防護具','身部防護具','手部防護具','足部防護具','其他防護具']
const ppeItemsByCategory: Record<string,string[]> = {
  頭部防護具: [
    '安全帽 藍鷹牌 (ABS) 旋鈕式 (黃)','安全帽 3M 牌透氣式 H700','配件：帽帶 配合插孔式/旋鈕式黃使用','A-3 鋁框 配合插孔式/旋鈕式黃使用',
    '塑膠內襯 插孔式 M-2','塑膠內襯 旋鈕式 M-22R','塑膠內襯 旋鈕式 3M 牌','防火頭盔 (耐 1,650℃) X20-VB','配件：防熱鍍金膜片 X20-VB 專用',
    '防熱頭盔 (耐 1,093℃) LAKELAND 510','配件：前置面罩 LAKELAND 510 專用 (MOQ5)','配件：防熱鍍金膜片 LAKELAND 510 專用 (MOQ5)',
    '防火頭罩 藍鷹牌 AL-1','配件：鍍鋁片 (外) 藍鷹牌 AL-1','配件：玻璃片 (中) 藍鷹牌 AL-1','配件：PC 片 (內) 藍鷹牌 AL-1',
    '簡易式頭盔 B1 黃色','無塵室 - 頭盔 A5730','無塵室 - 頭帶 搭配 WF5605A 白色夾層鬆緊帶','無塵帽 A6006',
  ],
}
const ppeSizesByItem: Record<string,string[]> = {}
for (const it of ppeItemsByCategory['頭部防護具']) {
  ppeSizesByItem[it] = it.startsWith('安全帽') ? ['可調整','M','L'] : ['單一尺寸']
}
const PPE_PLACEHOLDER = new URL("@/assets/items/placeholder.png", import.meta.url).href
const PPE_HEAD_IMAGES: Record<string,string> = {
  '安全帽 藍鷹牌 (ABS) 旋鈕式 (黃)': new URL("@/assets/ppe/head/blueeagle_abs_yellow.jpg", import.meta.url).href,
  '安全帽 3M 牌透氣式 H700':       new URL("@/assets/ppe/head/3m_h700.jpg", import.meta.url).href,
}
const ppePreview = (row:PpeRow) => PPE_HEAD_IMAGES[row.item] ?? PPE_PLACEHOLDER

function ppeOnCategory(row:PpeRow){ row.item=''; row.size='' }
function ppeOnItem(row:PpeRow){ row.size = ppeSizesByItem[row.item]?.[0] ?? '單一尺寸' }

function ppeSubmit(){
  const invalid = ppeRows.some(r => !r.datetime || !r.category || !r.item || !r.size || !r.qty)
  if(invalid){ alert('防護具入貨：每一筆都需完整（入庫時間 / 類別 / 名稱 / 尺寸 / 數量）'); return }
  const payload = { type:'inbound-ppe', submittedAt:new Date().toISOString(), rows: ppeRows.map(r=>({...r})) }
  console.table(payload.rows)
  alert(' 防護具入貨送出')
  ppeRows.splice(0, ppeRows.length, { id: ppeId++, datetime: nowLocal(), category:'', item:'', size:'', qty:1 })
}

const stationFile = ref<HTMLInputElement|null>(null)
const sewFile     = ref<HTMLInputElement|null>(null)
const ppeFile     = ref<HTMLInputElement|null>(null)
</script>

<style scoped>
input:disabled, select:disabled { background: #f3f4f6; opacity: .65; cursor: not-allowed; }
.req-wrap { max-width: 1200px; margin: 24px auto; display: grid; grid-template-columns: 240px 1fr; gap: 24px; }
.sidebar { display: flex; flex-direction: column; gap: 25px; }
.side-btn {
  border: none; padding: 16px 14px; border-radius: 12px; font-weight: 800; font-size: 18px;
  background: linear-gradient(135deg,#f0f4f7,#e8f0ee); cursor: pointer; transition: all .2s; text-align: center;
  box-shadow: 0 4px 12px rgba(0,0,0,.08);
}
.side-btn:hover{ background: linear-gradient(135deg,#dff2e8,#d4ede2); transform: translateY(-2px); }
.side-btn.active{ background: linear-gradient(135deg,#2d8659,#1f6a45); color:#fff; }
.card{ background:#fff; border-radius:14px; box-shadow:0 14px 30px rgba(0,0,0,.08); padding:24px 24px 28px; }
.card-title{ margin:0 0 18px; font-size:26px; font-weight:900; letter-spacing:.3px; color:#0f172a; }
.card-title-row{ display:flex; align-items:center; justify-content:space-between; margin:0 0 20px; }
.title-actions{ display:flex; gap:12px; }
.btn-outline{
  padding:10px 14px; border-radius:10px; border:5px solid #bfe8d7; background:#fff; font-weight:800; font-size:16px; cursor:pointer;
}
.btn-outline:hover{ background: linear-gradient(135deg,#2d8659,#1f6a45); color:#fff; }
.hidden-file{ display:none; }
.lines{ display:flex; flex-direction:column; gap:18px; }
.line-row{ border:1px dashed #e3ece8; border-radius:12px; background:#fafdfc; padding:14px; }
.line-head{ display:flex; align-items:center; justify-content:space-between; margin-bottom:12px; }
.line-head .title{ font-weight:900; font-size:18px; }
.line-actions{ display:flex; gap:10px; }
.line-body{ display:grid; grid-template-columns: 1fr 180px; gap:16px; }
.line-fields{ display:grid; grid-template-columns: repeat(auto-fit,minmax(240px,1fr)); gap:18px; }
.form-control{ display:flex; flex-direction:column; }
.form-control label{ font-weight:800; margin-bottom:8px; font-size:16px; color:#334155; }
.form-control input, .form-control select{
  height:46px; padding:0 14px; border-radius:10px; border:1px solid #d5dde0; outline:none;
  font-size:16px; color:#0f172a; background:#fff; transition: box-shadow .15s ease, border-color .15s ease;
}
.form-control input:focus,.form-control select:focus{ border-color:#2d8659; box-shadow:0 0 0 3px rgba(45,134,89,.25); }
.form-control.small{ max-width:240px; }
.form-control.xsmall{ max-width:140px; }
.preview{ border-radius:10px; border:1px solid #e2e8f0; background:#fff; overflow:hidden; display:flex; flex-direction:column; align-items:center; justify-content:center; }
.preview img{ width:100%; height:120px; object-fit:contain; }
.preview .cap{ font-size:14px; color:#475569; padding:8px 0; text-align:center; }
.actions{ display:flex; gap:14px; margin-top:16px; justify-content:flex-end; }
.btn-primary{
  background:linear-gradient(135deg,#2d8659,#1f6a45); color:#fff; border:none; border-radius:999px;
  padding:12px 22px; font-weight:900; font-size:16px; cursor:pointer; box-shadow:0 6px 16px rgba(0,0,0,.2);
}
.btn-primary:hover{ filter:brightness(1.08); }
.btn-secondary{ border:1px solid #cfe0db; background:#f7fbfa; border-radius:999px; padding:12px 18px; text-decoration:none; color:#0f172a; font-weight:900; font-size:16px; }
.btn-ghost{ border:1px solid #e2e8f0; background:#fff; border-radius:10px; height:40px; cursor:pointer; font-weight:800; font-size:15px; padding:0 14px; }
.btn-ghost:disabled{ opacity:.45; cursor:not-allowed; }
@media (max-width: 920px){
  .req-wrap{ grid-template-columns: 1fr; }
  .line-body{ grid-template-columns: 1fr; }
}
</style>
