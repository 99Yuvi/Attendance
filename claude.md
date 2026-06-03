# GetGabs Design System

You are helping build UI for **GetGabs**, a WhatsApp marketing SaaS platform.
Always follow this design system exactly. Do not invent patterns not defined here.

---

## Technology Stack

- React + Vite + Inertia.js
- **shadcn/ui components only** — never raw HTML equivalents when a shadcn component exists
- Tailwind CSS
- Inter font (swap to system fonts for Arabic/Hebrew/Urdu)

---

# GetGabs UX Guidelines

You are helping write user-friendly copy and interactions for GetGabs, a WhatsApp marketing platform used by both technical and non-technical users (ages 20-45).

## Target Audience Psychology

**20-28**: Fast, modern, visually engaging - smooth animations, minimal clicks
**28-38**: Efficient, professional - keyboard shortcuts, clear hierarchy
**38-45**: Clear, reliable - good contrast, simple navigation, clear feedback

## Core Principle

_If your mom wouldn't understand it, rewrite it._

## Design Philosophy

**Grayscale UI with controlled color use.** Inspired by Intercom and Superhuman.

Color appears in exactly these places — nowhere else:

1. **Primary buttons** → Slate-700 `#334155`
1. **Status indicators** (badges, alerts, toasts) → Green / Orange / Red — always outline style
1. **Pastel use cases** → Tags, pipeline stages, avatar fallbacks, empty state icons, banners, charts, stat card icons — see Pastel Guide section

Everything else is grayscale. Navigation, tabs, secondary buttons, cards, page backgrounds — all grayscale.

---

## Color Tokens

### Primary Accent

| Token                 | Value                 | Use                                          |
| --------------------- | --------------------- | -------------------------------------------- |
| `bg-primary`          | `#334155` (Slate-700) | Primary buttons ONLY                         |
| `hover:bg-primary/85` | opacity variant       | Primary button hover (handled by button.jsx) |

### Status Colors — always outline style: `bg-{color}/10 text-{color} border border-{color}/20`

| Status  | Token              | Hex       |
| ------- | ------------------ | --------- |
| Success | `text-success`     | `#63d584` |
| Warning | `text-warning`     | `#FF9500` |
| Error   | `text-destructive` | `#FF3B30` |

### Grayscale Tokens — always use these, never hardcode gray values

| Token                   | Use                                    |
| ----------------------- | -------------------------------------- |
| `text-foreground`       | Primary text                           |
| `text-muted-foreground` | Secondary text, captions, placeholders |
| `bg-background`         | Page / app background                  |
| `bg-card`               | Card backgrounds                       |
| `bg-secondary`          | Hover states, active nav backgrounds   |
| `border-border`         | All borders and dividers               |

---

## Typography

```jsx
<h1 className="text-3xl font-semibold text-foreground">Page Title</h1>
<h2 className="text-2xl font-semibold text-foreground">Section Heading</h2>
<h3 className="text-xl font-semibold text-foreground">Card Title</h3>
<p className="text-base text-foreground">Body text</p>
<p className="text-sm text-muted-foreground">Caption / helper text</p>
```

---

## Spacing (8px grid)

| Class   | Value | Use             |
| ------- | ----- | --------------- |
| `p-2`   | 8px   | Tight / compact |
| `p-4`   | 16px  | Default padding |
| `p-5`   | 20px  | Cards           |
| `p-6`   | 24px  | Page sections   |
| `gap-2` | 8px   | Tight gaps      |
| `gap-4` | 16px  | Default gaps    |
| `gap-6` | 24px  | Section gaps    |

---

## Border Radius

| Context           | Class          | px   |
| ----------------- | -------------- | ---- |
| Buttons / inputs  | `rounded-md`   | 6px  |
| Cards             | `rounded-lg`   | 8px  |
| Modals / sheets   | `rounded-xl`   | 12px |
| Avatars / circles | `rounded-full` | —    |

---

## Outline Design System

GetGabs uses **outline style** as its default visual language for interactive elements, status indicators, and containers. Solid fills are reserved for primary actions only.

### Outline vs Solid — decision rule

```
Primary action?          → Solid indigo fill (bg-primary text-white)
Destructive action?      → Red outline (bg-destructive/10 text-destructive border border-destructive/20)
Status indicator?        → Colored outline (bg-{color}/10 text-{color} border border-{color}/20)
Tag / pipeline badge?    → Pastel outline (bg-{color}-50 text-{color}-700 border border-{color}-200)
Secondary / neutral?     → Gray outline (border border-border text-foreground bg-transparent)
Container / panel?       → border border-border bg-card (or bg-background)
```

### Outline card variants

```jsx
// Default card — subtle bg, standard border
<Card>…</Card>

// Bordered card — white bg, stronger outline, no shadow (forms, settings)
<Card className="bg-background border border-border shadow-none">…</Card>

// Highlighted card — pastel bg with colored border (feature callouts)
<Card className="bg-indigo-50 border border-indigo-200 shadow-none">…</Card>

// Danger zone card — destructive outline (irreversible settings)
<Card className="bg-destructive/5 border border-destructive/20 shadow-none">…</Card>
```

### Outline input states

```jsx
// Default
<Input />
// border border-border (shadcn default)

// Error
<Input className="border-destructive focus-visible:ring-destructive" />

// Read-only
<Input readOnly className="bg-muted text-muted-foreground cursor-default" />

// Disabled — do not override, use shadcn default
// opacity-50 cursor-not-allowed
```

### Where outline style applies

| Element             | Style                                                             |
| ------------------- | ----------------------------------------------------------------- |
| Secondary buttons   | `border border-border bg-transparent text-foreground`             |
| Destructive buttons | `border border-destructive/20 bg-destructive/10 text-destructive` |
| Status badges       | `border border-{color}/20 bg-{color}/10 text-{color}`             |
| Alerts              | `border border-{color}/20 bg-{color}/10 text-{color}`             |
| Tag badges          | `border border-{color}-200 bg-{color}-50 text-{color}-700`        |
| Pipeline badges     | `border border-{color}-200 bg-{color}-50 text-{color}-700`        |
| Feature banners     | `border border-indigo-200 bg-indigo-50`                           |
| Bordered cards      | `border border-border shadow-none`                                |
| `<kbd>` elements    | `border border-border bg-muted rounded-md px-1.5 py-0.5 text-xs`  |

---

## Buttons

```jsx
// PRIMARY — solid slate-700 (#334155), 1 per section max
<Button>Send Campaign</Button>

// SECONDARY — gray outline
<Button variant="outline">Cancel</Button>

// GHOST — no border, gray hover
<Button variant="ghost">Edit</Button>

// DESTRUCTIVE — red outline (NOT solid red)
<Button variant="destructive">Delete</Button>
// bg-destructive/10 text-destructive border border-destructive/20

// PREMIUM / AI — dark grayscale (NOT purple, NOT indigo)
<Button variant="premium">
  <Rocket className="h-4 w-4 me-2" />
  Upgrade to Pro
</Button>
// bg-gray-900 text-white border border-gray-700
```

**Rules:** Min height `h-9` or `h-10`. Only 1 primary per section. Icons: `h-4 w-4 me-2`.

---

## Navigation

All states **grayscale only** — never indigo, never colored.

```jsx
// Active
<NavItem className="bg-secondary text-foreground border border-border rounded-md px-3 py-2">
  <LayoutDashboard className="h-5 w-5 me-3" />
  Dashboard
</NavItem>

// Inactive
<NavItem className="text-muted-foreground hover:bg-secondary hover:text-foreground rounded-md px-3 py-2">
  <MessageSquare className="h-5 w-5 me-3" />
  Conversations
</NavItem>
```

Always include icons (`h-5 w-5`). Icon color always matches text color.

---

## Cards

```jsx
// Standard
<Card>
  <CardHeader>
    <CardTitle>Title</CardTitle>
    <CardDescription>Description</CardDescription>
  </CardHeader>
  <CardContent>…</CardContent>
</Card>

// With footer
<Card>
  <CardHeader><CardTitle>Title</CardTitle></CardHeader>
  <CardContent>…</CardContent>
  <CardFooter className="flex justify-end gap-2 border-t border-border pt-4">
    <Button variant="outline">Cancel</Button>
    <Button>Save</Button>
  </CardFooter>
</Card>
```

Card backgrounds: `bg-card` (default) or approved pastels only. Never bright/saturated.

---

## Badges

```jsx
// STATUS — colored outline only
<Badge variant="success">Active</Badge>
// bg-success/10 text-success border border-success/20

<Badge variant="warning">Pending</Badge>
// bg-warning/10 text-warning border border-warning/20

<Badge variant="destructive">Failed</Badge>
// bg-destructive/10 text-destructive border border-destructive/20

// NON-STATUS — grayscale outline
<Badge variant="secondary">Draft</Badge>
// bg-secondary text-muted-foreground border border-border

// PREMIUM — dark solid
<Badge variant="premium">Pro</Badge>
// bg-gray-900 text-white

// In tables — compact, NO icons
<Badge className="badge-sm" variant="success">Active</Badge>
```

Tag and pipeline badges use pastel outline style — defined in Pastel Guide.

---

## Data Tables

```jsx
<TooltipProvider>
    <Table>
        <TableHeader>
            <TableRow>
                <TableHead>Contact</TableHead>
                <TableHead>Status</TableHead>
                <TableHead>Last Message</TableHead>
                <TableHead className="text-end">Actions</TableHead>
            </TableRow>
        </TableHeader>
        <TableBody>
            <TableRow>
                <TableCell>
                    <div className="flex items-center gap-3">
                        <Tooltip>
                            <TooltipTrigger>
                                <Avatar className="h-8 w-8">
                                    <AvatarFallback className="bg-blue-50 text-blue-700 text-xs font-medium">
                                        JD
                                    </AvatarFallback>
                                </Avatar>
                            </TooltipTrigger>
                            <TooltipContent>John Doe</TooltipContent>
                        </Tooltip>
                        <span className="text-sm font-medium text-foreground">
                            John Doe
                        </span>
                    </div>
                </TableCell>
                <TableCell>
                    <Tooltip>
                        <TooltipTrigger>
                            <Badge className="badge-sm" variant="success">
                                Active
                            </Badge>
                        </TooltipTrigger>
                        <TooltipContent>
                            Contact is subscribed and receiving messages
                        </TooltipContent>
                    </Tooltip>
                </TableCell>
                <TableCell>
                    <Tooltip>
                        <TooltipTrigger asChild>
                            <span className="text-sm text-muted-foreground cursor-default">
                                2 hours ago
                            </span>
                        </TooltipTrigger>
                        <TooltipContent>Feb 9, 2026 at 10:34 AM</TooltipContent>
                    </Tooltip>
                </TableCell>
                <TableCell className="text-end">
                    <div className="flex items-center justify-end gap-1">
                        <Tooltip>
                            <TooltipTrigger asChild>
                                <Button variant="ghost" size="icon">
                                    <MessageSquare className="h-4 w-4" />
                                </Button>
                            </TooltipTrigger>
                            <TooltipContent>Send message</TooltipContent>
                        </Tooltip>
                        <DropdownMenu>
                            <DropdownMenuTrigger asChild>
                                <Button variant="ghost" size="icon">
                                    <MoreHorizontal className="h-4 w-4" />
                                </Button>
                            </DropdownMenuTrigger>
                            <DropdownMenuContent align="end" className="w-48">
                                <DropdownMenuItem>
                                    <Edit className="h-4 w-4 me-2" /> Edit
                                </DropdownMenuItem>
                                <DropdownMenuSeparator />
                                <DropdownMenuItem className="text-destructive focus:text-destructive">
                                    <Trash2 className="h-4 w-4 me-2" /> Delete
                                </DropdownMenuItem>
                            </DropdownMenuContent>
                        </DropdownMenu>
                    </div>
                </TableCell>
            </TableRow>
        </TableBody>
    </Table>
</TooltipProvider>
```

**Table rules:** `badge-sm` no icons · action buttons `ghost size="icon"` · destructive last after separator · actions column `text-end` · tooltips on avatars, badges, dates, action buttons.

---

## Alerts

Always outline style — colored text on tinted background with matching border.

```jsx
<Alert variant="success">
  <CheckCircle className="h-5 w-5" />
  <AlertTitle>Campaign sent!</AlertTitle>
  <AlertDescription>Your message is on its way to 1,234 contacts.</AlertDescription>
</Alert>
// bg-success/10 text-success border border-success/20

<Alert variant="destructive">
  <AlertCircle className="h-5 w-5" />
  <AlertTitle>Couldn't send message</AlertTitle>
  <AlertDescription>Check your internet connection and try again.</AlertDescription>
</Alert>

<Alert variant="warning">
  <AlertTriangle className="h-5 w-5" />
  <AlertTitle>Sending paused</AlertTitle>
  <AlertDescription>Messages will resume shortly.</AlertDescription>
</Alert>
```

Message rules: No jargon. Under 20 words. Actionable. Never blame the user.

---

## Toast / Sonner

```jsx
// Root layout — once
import { Toaster } from "@/components/ui/sonner";
<Toaster position="bottom-right" richColors />;

// Usage
import { toast } from "sonner";

toast.success("Campaign sent!", {
    description: "1,234 contacts will receive your message.",
});
toast.error("Couldn't send message", {
    description: "Check your internet connection.",
});
toast.warning("Sending paused", { description: "Resuming in 60s." });
toast.info("Campaign scheduled", {
    description: "Goes out at 10:00 AM tomorrow.",
});

// Delete — always offer Undo
toast.success("Contact deleted", {
    action: { label: "Undo", onClick: () => handleUndo() },
});

// Async
const id = toast.loading("Uploading file...");
toast.success("File uploaded!", { id });
```

Rules: `bottom-right` · `richColors` · always `description` · delete must have Undo · use `toast.loading` → resolve for async.

---

## Forms

```jsx
// Standard field
<div className="space-y-2">
  <Label htmlFor="name">Contact Name</Label>
  <Input id="name" placeholder="Enter name" />
</div>

// With helper text
<div className="space-y-2">
  <Label htmlFor="tag">Tag Name</Label>
  <Input id="tag" placeholder="e.g. VIP Customer" />
  <p className="text-sm text-muted-foreground">Used to segment your audience.</p>
</div>

// With error
<div className="space-y-2">
  <Label htmlFor="phone" className="text-destructive">Phone Number</Label>
  <Input id="phone" className="border-destructive focus-visible:ring-destructive" />
  <p className="text-sm text-destructive">Please enter a valid phone number.</p>
</div>

// Textarea
<div className="space-y-2">
  <Label htmlFor="msg">Message</Label>
  <Textarea id="msg" placeholder="Type your message..." className="min-h-[100px] resize-none" />
</div>

// Select (up to 5 items — use Combobox for 6+)
<div className="space-y-2">
  <Label>Status</Label>
  <Select>
    <SelectTrigger><SelectValue placeholder="Select status" /></SelectTrigger>
    <SelectContent>
      <SelectItem value="active">Active</SelectItem>
      <SelectItem value="paused">Paused</SelectItem>
    </SelectContent>
  </Select>
</div>

// Checkbox
<div className="flex items-center gap-2">
  <Checkbox id="notify" />
  <Label htmlFor="notify" className="text-sm font-normal cursor-pointer">
    Notify agent on assignment
  </Label>
</div>
```

Rules: Always `Label` + `htmlFor` · error `text-destructive` below field · helper `text-muted-foreground` below field · `space-y-4` between fields · submit button `variant="default"` at bottom-end.

---

## Combobox (Searchable Dropdown)

Use instead of `<Select>` for 6+ items or when search is needed.

```jsx
import { useState } from "react";
import { Check, ChevronsUpDown } from "lucide-react";
import { cn } from "@/lib/utils";
import { Button } from "@/components/ui/button";
import {
    Command,
    CommandEmpty,
    CommandGroup,
    CommandInput,
    CommandItem,
    CommandList,
} from "@/components/ui/command";
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from "@/components/ui/popover";

const agents = [
    { value: "rahul", label: "Rahul Sharma" },
    { value: "priya", label: "Priya Mehta" },
];

export function AgentCombobox() {
    const [open, setOpen] = useState(false);
    const [value, setValue] = useState("");

    return (
        <Popover open={open} onOpenChange={setOpen}>
            <PopoverTrigger asChild>
                <Button
                    variant="outline"
                    role="combobox"
                    aria-expanded={open}
                    className="w-[240px] justify-between font-normal"
                >
                    {value
                        ? agents.find((a) => a.value === value)?.label
                        : "Assign to agent..."}
                    <ChevronsUpDown className="h-4 w-4 ms-2 shrink-0 opacity-50" />
                </Button>
            </PopoverTrigger>
            <PopoverContent className="w-[240px] p-0">
                <Command>
                    <CommandInput placeholder="Search agents..." />
                    <CommandList>
                        <CommandEmpty>No agent found.</CommandEmpty>
                        <CommandGroup>
                            {agents.map((agent) => (
                                <CommandItem
                                    key={agent.value}
                                    value={agent.value}
                                    onSelect={(current) => {
                                        setValue(
                                            current === value ? "" : current,
                                        );
                                        setOpen(false);
                                    }}
                                >
                                    <Check
                                        className={cn(
                                            "h-4 w-4 me-2",
                                            value === agent.value
                                                ? "opacity-100"
                                                : "opacity-0",
                                        )}
                                    />
                                    {agent.label}
                                </CommandItem>
                            ))}
                        </CommandGroup>
                    </CommandList>
                </Command>
            </PopoverContent>
        </Popover>
    );
}
```

Rules: Trigger `variant="outline" font-normal` · always `CommandInput` with placeholder · always `CommandEmpty` · selected item shows `Check`, unselected `opacity-0` (preserves alignment) · match trigger and popover widths.

---

## Switch

```jsx
// Simple
<div className="flex items-center gap-3">
  <Switch id="notifications" />
  <Label htmlFor="notifications">Enable notifications</Label>
</div>

// Settings row (Intercom-style)
<div className="flex items-center justify-between py-4 border-b border-border">
  <div className="space-y-0.5">
    <Label htmlFor="ai-bot" className="text-sm font-medium text-foreground">AI Chatbot</Label>
    <p className="text-sm text-muted-foreground">Auto-reply to incoming messages using AI.</p>
  </div>
  <Switch id="ai-bot" />
</div>
```

**Switch vs Checkbox:** Switch = instant effect, no save. Checkbox = form field, requires submit.

---

## Dialog

```jsx
<Dialog>
    <DialogTrigger asChild>
        <Button>Add Contact</Button>
    </DialogTrigger>
    <DialogContent className="sm:max-w-[480px]">
        <DialogHeader>
            <DialogTitle>Add Contact</DialogTitle>
            <DialogDescription>
                Add a new contact to your audience.
            </DialogDescription>
        </DialogHeader>
        <div className="space-y-4 py-2">
            <div className="space-y-2">
                <Label htmlFor="name">Name</Label>
                <Input id="name" placeholder="Full name" />
            </div>
        </div>
        <DialogFooter>
            <Button variant="outline">Cancel</Button>
            <Button>Add Contact</Button>
        </DialogFooter>
    </DialogContent>
</Dialog>
```

Rules: `sm:max-w-[480px]` standard · `sm:max-w-[640px]` complex · Cancel (outline) start, Primary end · 1 primary only · non-destructive actions only.

---

## Alert Dialog

For **all destructive / irreversible actions** — delete, disconnect, cancel subscription.

```jsx
<AlertDialog>
    <AlertDialogTrigger asChild>
        <Button variant="destructive">Delete Contact</Button>
    </AlertDialogTrigger>
    <AlertDialogContent>
        <AlertDialogHeader>
            <AlertDialogTitle>Delete this contact?</AlertDialogTitle>
            <AlertDialogDescription>
                Rahul Sharma and all their conversation history will be
                permanently deleted. This cannot be undone.
            </AlertDialogDescription>
        </AlertDialogHeader>
        <AlertDialogFooter>
            <AlertDialogCancel>Cancel</AlertDialogCancel>
            <AlertDialogAction className="bg-destructive text-white hover:bg-destructive/90">
                Delete
            </AlertDialogAction>
        </AlertDialogFooter>
    </AlertDialogContent>
</AlertDialog>
```

Rules: Question title · description states what is lost + “This cannot be undone.” · Confirm `bg-destructive text-white` rightmost · never use `Dialog` for destructive actions.

---

## Tabs

```jsx
<Tabs defaultValue="all">
    <TabsList>
        <TabsTrigger value="all">All Chats</TabsTrigger>
        <TabsTrigger value="mine">
            My Chats{" "}
            <Badge className="badge-sm ms-1.5" variant="secondary">
                4
            </Badge>
        </TabsTrigger>
        <TabsTrigger value="unread">Unread</TabsTrigger>
    </TabsList>
    <TabsContent value="all">…</TabsContent>
    <TabsContent value="mine">…</TabsContent>
    <TabsContent value="unread">…</TabsContent>
</Tabs>
```

Rules: Active state = shadcn default, never override with indigo · labels 1–2 words · count badge `badge-sm ms-1.5 variant="secondary"`.

---

## Avatar

```jsx
// Standard
<Avatar className="h-10 w-10">
  <AvatarImage src="/avatars/rahul.jpg" alt="Rahul Sharma" />
  <AvatarFallback className="bg-blue-50 text-blue-700 text-sm font-medium">RS</AvatarFallback>
</Avatar>

// Sizes: h-8 w-8 (sm/tables) · h-10 w-10 (default) · h-12 w-12 (profile sidebar)

// With online indicator
<div className="relative">
  <Avatar className="h-10 w-10">
    <AvatarFallback className="bg-purple-50 text-purple-700 text-sm font-medium">PM</AvatarFallback>
  </Avatar>
  <span className="absolute bottom-0 end-0 h-2.5 w-2.5 rounded-full bg-success border-2 border-background" />
</div>
```

Color from name hash (same person = same color always):

```jsx
const AVATAR_COLORS = [
    { bg: "bg-blue-50", text: "text-blue-700" },
    { bg: "bg-purple-50", text: "text-purple-700" },
    { bg: "bg-green-50", text: "text-green-700" },
    { bg: "bg-amber-50", text: "text-amber-700" },
    { bg: "bg-rose-50", text: "text-rose-700" },
    { bg: "bg-teal-50", text: "text-teal-700" },
    { bg: "bg-orange-50", text: "text-orange-700" },
    { bg: "bg-indigo-50", text: "text-indigo-700" },
];
const getAvatarColor = (name) =>
    AVATAR_COLORS[name.charCodeAt(0) % AVATAR_COLORS.length];
```

Always wrap in `Tooltip` showing full name in tables.

---

## Empty States

```jsx
<div className="flex flex-col items-center justify-center py-12 text-center">
    <div className="h-14 w-14 rounded-full bg-blue-50 flex items-center justify-center mb-4">
        <Users className="h-7 w-7 text-blue-400" />
    </div>
    <h3 className="text-lg font-semibold text-foreground">No contacts yet</h3>
    <p className="text-sm text-muted-foreground mt-1 mb-4 max-w-xs">
        Import your customer contacts to start sending messages.
    </p>
    <Button>Import Contacts</Button>
</div>
```

Icon circle color by context:

| Screen           | Circle                                 |
| ---------------- | -------------------------------------- |
| Contacts         | `bg-blue-50 / text-blue-400`           |
| Campaigns        | `bg-purple-50 / text-purple-400`       |
| Inbox / Chats    | `bg-green-50 / text-green-400`         |
| Pipeline / Leads | `bg-amber-50 / text-amber-400`         |
| Error / Failed   | `bg-rose-50 / text-rose-400`           |
| General          | `bg-secondary / text-muted-foreground` |

---

## Skeleton Loading

Use skeletons — **never spinners** — for all loading states.

```jsx
// Text lines
<div className="space-y-3">
  <Skeleton className="h-4 w-[250px]" />
  <Skeleton className="h-4 w-[200px]" />
</div>

// List / card item
<div className="flex items-center gap-3">
  <Skeleton className="h-10 w-10 rounded-full" />
  <div className="space-y-2">
    <Skeleton className="h-4 w-[150px]" />
    <Skeleton className="h-3 w-[100px]" />
  </div>
</div>

// Table row
<div className="flex items-center gap-4 py-3">
  <Skeleton className="h-8 w-8 rounded-full" />
  <Skeleton className="h-4 w-[35%]" />
  <Skeleton className="h-4 w-[20%]" />
  <Skeleton className="h-5 w-[60px] rounded-full" />
</div>
```

---

## Progress

```jsx
<div>
    <div className="flex justify-between mb-2">
        <span className="text-sm font-medium text-foreground">
            Importing contacts...
        </span>
        <span className="text-sm text-muted-foreground">67%</span>
    </div>
    <Progress value={67} />
    <p className="text-xs text-muted-foreground mt-2">
        1,340 of 2,000 contacts imported
    </p>
</div>
```

---

## Sheet (Side Panel)

```jsx
// Detail panel
<Sheet>
  <SheetTrigger asChild><Button variant="ghost">View Details</Button></SheetTrigger>
  <SheetContent className="w-[400px] sm:w-[480px] overflow-y-auto">
    <SheetHeader>
      <SheetTitle>Contact Details</SheetTitle>
      <SheetDescription>Rahul Sharma · +91 98765 43210</SheetDescription>
    </SheetHeader>
    <div className="mt-6 space-y-6">…</div>
  </SheetContent>
</Sheet>

// Filter panel — flex col with sticky footer
<Sheet>
  <SheetTrigger asChild>
    <Button variant="outline"><SlidersHorizontal className="h-4 w-4 me-2" />Filters</Button>
  </SheetTrigger>
  <SheetContent side="right" className="w-[320px] flex flex-col">
    <SheetHeader><SheetTitle>Filter Contacts</SheetTitle></SheetHeader>
    <div className="flex-1 overflow-y-auto mt-6 space-y-4">…</div>
    <div className="border-t border-border pt-4 flex gap-2">
      <Button variant="outline" className="flex-1">Reset</Button>
      <Button className="flex-1">Apply</Button>
    </div>
  </SheetContent>
</Sheet>
```

Widths: `w-[320px]` filters · `w-[400px]` details · `w-[480px]` complex forms.
Always `side="right"` · filter sheet always has sticky footer.

---

## Command Palette

```jsx
export function CommandPalette() {
    const [open, setOpen] = useState(false);

    useEffect(() => {
        const handler = (e) => {
            if (e.key === "k" && (e.metaKey || e.ctrlKey)) {
                e.preventDefault();
                setOpen((o) => !o);
            }
        };
        document.addEventListener("keydown", handler);
        return () => document.removeEventListener("keydown", handler);
    }, []);

    return (
        <CommandDialog open={open} onOpenChange={setOpen}>
            <CommandInput placeholder="Search contacts, campaigns, chats..." />
            <CommandList>
                <CommandEmpty>No results found.</CommandEmpty>
                <CommandGroup heading="Contacts">
                    <CommandItem onSelect={() => navigate("/contacts/1")}>
                        <User className="h-4 w-4 me-2" />
                        Rahul Sharma
                    </CommandItem>
                </CommandGroup>
                <CommandSeparator />
                <CommandGroup heading="Actions">
                    <CommandItem onSelect={() => navigate("/campaigns/new")}>
                        <Plus className="h-4 w-4 me-2" />
                        New Campaign
                    </CommandItem>
                </CommandGroup>
            </CommandList>
        </CommandDialog>
    );
}
```

Add to root layout. Trigger: `⌘K` / `Ctrl+K`.

---

## Popover

```jsx
// Info bubble
<Popover>
  <PopoverTrigger asChild>
    <Button variant="ghost" size="icon"><Info className="h-4 w-4 text-muted-foreground" /></Button>
  </PopoverTrigger>
  <PopoverContent className="w-72">
    <p className="text-sm text-muted-foreground">The 24-hour session window opens when a customer messages you first.</p>
  </PopoverContent>
</Popover>

// Tag picker
<Popover>
  <PopoverTrigger asChild>
    <Button variant="outline" size="sm"><Tag className="h-3.5 w-3.5 me-1.5" />Add Tag</Button>
  </PopoverTrigger>
  <PopoverContent className="w-56 p-2" align="start">
    {tags.map(tag => (
      <button key={tag.id} onClick={() => addTag(tag)}
        className="w-full flex items-center gap-2 px-2 py-1.5 rounded-md text-sm hover:bg-secondary text-start"
      >
        <span className={cn("h-2 w-2 rounded-full", tag.dotColor)} />
        {tag.name}
      </button>
    ))}
  </PopoverContent>
</Popover>
```

---

## HoverCard

```jsx
<HoverCard>
    <HoverCardTrigger asChild>
        <button className="text-sm font-medium text-foreground underline-offset-4 hover:underline">
            Rahul Sharma
        </button>
    </HoverCardTrigger>
    <HoverCardContent className="w-72" align="start">
        <div className="flex gap-3">
            <Avatar className="h-10 w-10">
                <AvatarFallback className="bg-blue-50 text-blue-700 text-sm font-medium">
                    RS
                </AvatarFallback>
            </Avatar>
            <div className="space-y-1">
                <p className="text-sm font-semibold text-foreground">
                    Rahul Sharma
                </p>
                <p className="text-sm text-muted-foreground">+91 98765 43210</p>
                <div className="flex gap-1 pt-1">
                    <Badge className="badge-sm" variant="success">
                        Active
                    </Badge>
                    <Badge className="badge-sm" variant="secondary">
                        VIP
                    </Badge>
                </div>
            </div>
        </div>
    </HoverCardContent>
</HoverCard>
```

---

## Breadcrumb

```jsx
<Breadcrumb>
    <BreadcrumbList>
        <BreadcrumbItem>
            <BreadcrumbLink href="/campaigns">Campaigns</BreadcrumbLink>
        </BreadcrumbItem>
        <BreadcrumbSeparator />
        <BreadcrumbItem>
            <BreadcrumbLink href="/campaigns/diwali-sale">
                Diwali Sale
            </BreadcrumbLink>
        </BreadcrumbItem>
        <BreadcrumbSeparator />
        <BreadcrumbItem>
            <BreadcrumbPage>Analytics</BreadcrumbPage>
        </BreadcrumbItem>
    </BreadcrumbList>
</Breadcrumb>
```

---

## Accordion

```jsx
<Accordion type="single" collapsible className="space-y-2">
    <AccordionItem
        value="notifications"
        className="border border-border rounded-lg px-4"
    >
        <AccordionTrigger className="text-sm font-medium hover:no-underline">
            Notification Settings
        </AccordionTrigger>
        <AccordionContent className="space-y-4 pb-4">…</AccordionContent>
    </AccordionItem>
</Accordion>
```

---

## Separator

```jsx
<Separator className="my-4" />

// Labeled
<div className="relative my-6">
  <Separator />
  <span className="absolute start-1/2 -translate-x-1/2 -translate-y-1/2 bg-background px-2 text-xs text-muted-foreground">
    OR
  </span>
</div>
```

---

## Page Layout

```jsx
<div className="flex h-screen bg-background overflow-hidden">
    <aside className="w-64 shrink-0 border-e border-border flex flex-col">
        <div className="h-16 flex items-center px-6 border-b border-border">
            <span className="text-lg font-semibold text-foreground">
                GetGabs
            </span>
        </div>
        <nav className="flex-1 p-3 space-y-1 overflow-y-auto">…</nav>
        <div className="p-3 border-t border-border">…</div>
    </aside>

    <div className="flex-1 flex flex-col overflow-hidden">
        <header className="h-16 shrink-0 border-b border-border flex items-center px-6 gap-4">
            <h1 className="text-xl font-semibold text-foreground">
                Page Title
            </h1>
            <div className="ms-auto flex items-center gap-2">…</div>
        </header>
        <main className="flex-1 overflow-y-auto p-6">
            <div className="max-w-6xl mx-auto space-y-6">…</div>
        </main>
    </div>
</div>
```

Fixed: Sidebar `w-64` · Topbar `h-16` · Content `max-w-6xl` · Split view left panel `w-80`.

---

## Icon Usage

| Context         | Size | Class         |
| --------------- | ---- | ------------- |
| Nav items       | 20px | `h-5 w-5`     |
| Buttons         | 16px | `h-4 w-4`     |
| Badges / inline | 14px | `h-3.5 w-3.5` |
| Alerts          | 20px | `h-5 w-5`     |
| Empty state     | 28px | `h-7 w-7`     |
| Table actions   | 16px | `h-4 w-4`     |

Always `lucide-react`. Color inherits from text (`currentColor`). Exception: alert icons match their status color.

---

## Pastel Color Guide

Pastels are **only allowed in these 7 contexts**. Never use pastels outside this list.

### Approved palette — always `-50` background, `-700` text, `-200` border

```
bg-blue-50   text-blue-700   border-blue-200
bg-purple-50 text-purple-700 border-purple-200
bg-green-50  text-green-700  border-green-200
bg-amber-50  text-amber-700  border-amber-200
bg-rose-50   text-rose-700   border-rose-200
bg-orange-50 text-orange-700 border-orange-200
bg-teal-50   text-teal-700   border-teal-200
bg-indigo-50 text-indigo-700 border-indigo-200
```

### 1 — Tag Badges

Outline style: `border border-{color}-200 bg-{color}-50 text-{color}-700`

```jsx
const TAG_COLORS = {
  blue:   { bg: "bg-blue-50",   text: "text-blue-700",   border: "border-blue-200"   },
  purple: { bg: "bg-purple-50", text: "text-purple-700", border: "border-purple-200" },
  green:  { bg: "bg-green-50",  text: "text-green-700",  border: "border-green-200"  },
  amber:  { bg: "bg-amber-50",  text: "text-amber-700",  border: "border-amber-200"  },
  rose:   { bg: "bg-rose-50",   text: "text-rose-700",   border: "border-rose-200"   },
  orange: { bg: "bg-orange-50", text: "text-orange-700", border: "border-orange-200" },
  teal:   { bg: "bg-teal-50",   text: "text-teal-700",   border: "border-teal-200"   },
}

<span className={cn(
  "inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium border",
  TAG_COLORS[tag.color].bg, TAG_COLORS[tag.color].text, TAG_COLORS[tag.color].border
)}>
  {tag.name}
</span>
```

### 2 — Pipeline Stage Badges

Outline style: `border border-{color}-200 bg-{color}-50 text-{color}-700`

```jsx
const PIPELINE_STAGES = {
    new_lead: {
        label: "New Lead",
        bg: "bg-blue-50",
        text: "text-blue-700",
        border: "border-blue-200",
    },
    qualified: {
        label: "Qualified",
        bg: "bg-indigo-50",
        text: "text-indigo-700",
        border: "border-indigo-200",
    },
    proposal_sent: {
        label: "Proposal Sent",
        bg: "bg-purple-50",
        text: "text-purple-700",
        border: "border-purple-200",
    },
    negotiation: {
        label: "Negotiation",
        bg: "bg-amber-50",
        text: "text-amber-700",
        border: "border-amber-200",
    },
    closed_won: {
        label: "Closed Won",
        bg: "bg-green-50",
        text: "text-green-700",
        border: "border-green-200",
    },
    closed_lost: {
        label: "Closed Lost",
        bg: "bg-secondary",
        text: "text-muted-foreground",
        border: "border-border",
    },
};
// closed_lost is grayscale — a lost deal should not draw attention
```

### 3 — Avatar Fallback Backgrounds

Derived from name hash. See Avatar section above for `getAvatarColor()` implementation.

### 4 — Empty State Icon Circles

Pastel circle behind icon. See Empty States section above for color-per-context table.

### 5 — Feature / Onboarding Banners

Outline style: `border border-indigo-200 bg-indigo-50`

```jsx
<div className="flex items-start gap-3 rounded-lg bg-indigo-50 border border-indigo-200 p-4">
    <div className="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center shrink-0">
        <Sparkles className="h-4 w-4 text-indigo-600" />
    </div>
    <div className="flex-1 min-w-0">
        <p className="text-sm font-medium text-indigo-900">
            AI Replies are now available
        </p>
        <p className="text-sm text-indigo-700 mt-0.5">
            Let AI handle common questions automatically.
        </p>
    </div>
    <Button
        variant="ghost"
        size="icon"
        className="text-indigo-400 hover:text-indigo-600 hover:bg-indigo-100 shrink-0"
    >
        <X className="h-4 w-4" />
    </Button>
</div>
```

`indigo-50` for AI/Pro features · `blue-50` for general tips.

### 6 — Chart Fills

```jsx
const CHART_COLORS = {
    delivered: "#bfdbfe", // blue-200
    read: "#c4b5fd", // violet-300
    replied: "#6ee7b7", // emerald-300
    failed: "#fca5a5", // red-300
};
```

### 7 — Stat / Metric Card Icon Containers

```jsx
const METRIC_ICONS = {
  contacts:  { icon: Users,         bg: "bg-blue-50",   color: "text-blue-500"   },
  campaigns: { icon: Megaphone,     bg: "bg-purple-50", color: "text-purple-500" },
  messages:  { icon: MessageSquare, bg: "bg-green-50",  color: "text-green-500"  },
  revenue:   { icon: DollarSign,    bg: "bg-amber-50",  color: "text-amber-500"  },
  leads:     { icon: Target,        bg: "bg-indigo-50", color: "text-indigo-500" },
  open_rate: { icon: MailOpen,      bg: "bg-teal-50",   color: "text-teal-500"   },
}

<div className={cn("h-10 w-10 rounded-lg flex items-center justify-center", metric.bg)}>
  <metric.icon className={cn("h-5 w-5", metric.color)} />
</div>
```

### Pastels NOT allowed

| Location                              | Rule                                     |
| ------------------------------------- | ---------------------------------------- |
| Navigation                            | Grayscale tokens only                    |
| Buttons (any variant)                 | Indigo or grayscale only                 |
| Table row backgrounds                 | `bg-background` only                     |
| Page / app background                 | `bg-background` only                     |
| Status badges (Active/Pending/Failed) | Green/orange/red outline — defined above |
| Modal / dialog backgrounds            | `bg-background` only                     |
| Sidebar background                    | `bg-background` or `bg-card` only        |

---

## RTL Support

Arabic, Hebrew, Urdu, Persian (Farsi) — the entire UI mirrors when RTL is active.

### Setup

```jsx
const RTL_LOCALES = ["ar", "he", "ur", "fa"]
const isRTL = RTL_LOCALES.includes(locale)
<html lang={locale} dir={isRTL ? "rtl" : "ltr"}>
```

### Logical properties — always, no exceptions

| ❌ Never     | ✅ Always    |
| ------------ | ------------ |
| `ml-`        | `ms-`        |
| `mr-`        | `me-`        |
| `pl-`        | `ps-`        |
| `pr-`        | `pe-`        |
| `left-`      | `start-`     |
| `right-`     | `end-`       |
| `text-left`  | `text-start` |
| `text-right` | `text-end`   |
| `rounded-l-` | `rounded-s-` |
| `rounded-r-` | `rounded-e-` |
| `border-l`   | `border-s`   |
| `border-r`   | `border-e`   |

### Component rules

```jsx
// Directional icons flip
<ChevronRight className={cn("h-4 w-4", isRTL && "rotate-180")} />
<ArrowRight   className={cn("h-4 w-4", isRTL && "rotate-180")} />

// User text inputs — auto-detect language
<Input    dir="auto" />
<Textarea dir="auto" />

// Dropdowns and popovers — align="end" is RTL-safe
<DropdownMenuContent align="end">…</DropdownMenuContent>
<PopoverContent      align="end">…</PopoverContent>

// Sheet mirrors automatically — no extra code needed
<SheetContent side="right">…</SheetContent>

// Absolutely positioned elements
<span className="absolute end-3 top-1/2 -translate-y-1/2">
  <Search className="h-4 w-4" />
</span>
```

### Typography for RTL

```jsx
const fontClass = isRTL
  ? "font-[system-ui,'Segoe_UI',Tahoma,sans-serif]"
  : "font-inter"

<body className={cn("font-inter", isRTL && "text-[17px] leading-relaxed")}>
```

### WhatsApp message bubbles

```jsx
// Customer — inline-start
<div className="flex justify-start">
  <div className="bg-card border border-border rounded-e-xl rounded-b-xl ps-4 pe-4 pt-2 pb-2 max-w-[70%]">
    <p className="text-sm text-foreground" dir="auto">{message.text}</p>
    <span className="text-xs text-muted-foreground flex justify-end mt-1">{message.time}</span>
  </div>
</div>

// Agent — inline-end
<div className="flex justify-end">
  <div className="bg-primary text-white rounded-s-xl rounded-b-xl ps-4 pe-4 pt-2 pb-2 max-w-[70%]">
    <p className="text-sm" dir="auto">{message.text}</p>
  </div>
</div>
```

---

## Rules (Always Apply)

**Core**

1. Min button height `h-9` or `h-10`
1. Min body text `text-base` (16px)
1. Only 1 primary button per section
1. Always shadcn/ui — never raw HTML equivalents
1. Dark mode via CSS variable tokens only — never hardcode `gray-100` etc., always use `bg-secondary`, `border-border`, `text-foreground`, `text-muted-foreground`
1. Inter font — system fonts for Arabic/Hebrew/Urdu
1. Skeleton loaders — never spinners
1. Mobile friendly — touch targets 44px+
1. Min contrast 4.5:1

**Color** 10. `bg-primary` for primary buttons only — nowhere else 11. No color in navigation — grayscale tokens only 12. Premium/AI = `bg-gray-900 text-white` — never purple or indigo 13. Pastels only in the 7 approved contexts in Pastel Guide 14. Status badges/alerts always outline style: `bg-{color}/10 text-{color} border border-{color}/20`

**Outline** 15. Secondary buttons: `border border-border bg-transparent` 16. Destructive buttons: `bg-destructive/10 text-destructive border border-destructive/20` 17. Tags and pipeline badges: pastel outline `-50` bg, `-200` border, `-700` text 18. Cards needing clear separation: `border border-border shadow-none` 19. Input error: `border-destructive focus-visible:ring-destructive`

**Components** 20. Always `Label` + `htmlFor` on every form input 21. Error: `text-sm text-destructive` below field. Helper: `text-sm text-muted-foreground` 22. Dialog: Cancel (outline) on start, Primary on end 23. `AlertDialog` for ALL destructive/irreversible actions — never `Dialog` 24. AlertDialog: what is lost + “This cannot be undone.” 25. Tabs active = shadcn default — never indigo override 26. Switch = instant. Checkbox = form submit 27. Combobox for 6+ items or search needed 28. `badge-sm` without icons in tables 29. Avatar color from name hash — pastel, not grayscale

**Toast** 30. `bottom-right` · `richColors` · always `description` 31. Delete must offer Undo 32. `toast.loading` → resolve for async

**Layout** 33. Sidebar `w-64` · topbar `h-16` · content `max-w-6xl` 34. Sheet `side="right"` always 35. Filter sheet: sticky footer with Reset (outline) + Apply (primary) 36. Dropdown destructive: last item, after `DropdownMenuSeparator` 37. Icons: `lucide-react` only, sized per Icon Usage table

**RTL** 38. Logical properties always: `ms/me/ps/pe/start/end` — never `ml/mr/pl/pr/left/right` 39. Directional icons `rotate-180` in RTL 40. User inputs `dir="auto"` 41. `dir` on `<html>` from locale 42. Font swap for RTL scripts
