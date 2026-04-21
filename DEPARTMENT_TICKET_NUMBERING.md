# Department-Based Ticket Number System

## Overview

USTMS now uses an advanced department-based ticket numbering system that provides better organization, tracking, and identification of tickets by department.

## Format

The new ticket number format follows this pattern:
```
UTG-{DEPARTMENT_CODE}-{YEAR}-{SEQUENCE}
```

### Example
```
UTG-IT-2026-0045
```

### Format Breakdown
- **UTG**: Universal Ticketing System (prefix)
- **IT**: Department code (Information Technology)
- **2026**: Year the ticket was created
- **0045**: Sequential ticket number for that department in that year (4-digit, zero-padded)

## Department Codes

| Department | Code | Example Ticket Number |
|------------|------|---------------------|
| IT Department | IT | UTG-IT-2026-0001 |
| Human Resources | HR | UTG-HR-2026-0001 |
| Computer Science | CS | UTG-CS-2026-0001 |
| Business Administration | BA | UTG-BA-2026-0001 |
| Administration | ADM | UTG-ADM-2026-0001 |
| Finance | FIN | UTG-FIN-2026-0001 |
| Facilities | FAC | UTG-FAC-2026-0001 |
| Registry | REG | UTG-REG-2026-0001 |

## Features

### 1. Department-Specific Sequencing
- Each department has its own ticket sequence
- Sequences reset annually (year-based)
- Prevents cross-department number conflicts

### 2. Year-Based Reset
- Ticket sequences reset to 0001 each year
- Makes it easy to identify ticket volume by year
- Keeps numbers manageable and readable

### 3. Zero-Padded Sequences
- 4-digit sequence numbers (0001-9999)
- Consistent formatting and sorting
- Professional appearance

### 4. Unique Identification
- Every ticket number is unique across the system
- Easy to identify department and creation date
- Prevents duplicate numbers

## Benefits

### 1. Better Organization
- Tickets are automatically categorized by department
- Easy to filter and search by department
- Clear visual identification of ticket ownership

### 2. Improved Tracking
- Sequential numbering within each department
- Year-based tracking for reporting and analytics
- Easy to identify ticket volume trends

### 3. Scalability
- Supports up to 9,999 tickets per department per year
- Easy to add new departments
- Flexible format for future expansion

### 4. Professional Appearance
- Consistent, professional numbering format
- Easy to read and communicate
- Industry-standard approach

## Implementation Details

### Database Structure
- `department_ticket_sequences` table tracks sequences per department/year
- Atomic sequence generation prevents duplicates
- Database constraints ensure data integrity

### Automatic Generation
- Ticket numbers are generated automatically when tickets are created
- No manual intervention required
- Thread-safe sequence generation

### Backward Compatibility
- Existing tickets with old format (TKT-YYYY-XXXXXX) are updated automatically
- New format applies to all newly created tickets
- No disruption to existing workflows

## Usage Examples

### Creating a New Ticket
```php
// Automatic generation
$ticket = new Ticket([
    'title' => 'Network Issue',
    'department_id' => 1, // IT Department
]);
$ticket->save();
// Result: UTG-IT-2026-0001
```

### Parsing Ticket Numbers
```php
$ticketNumber = 'UTG-IT-2026-0045';
$info = Ticket::parseTicketNumber($ticketNumber);
// Result:
// [
//     'prefix' => 'UTG',
//     'department_code' => 'IT',
//     'year' => '2026',
//     'sequence' => 45
// ]
```

### Getting Formatted Information
```php
$ticket = Ticket::find(1);
$formatted = $ticket->formatted_ticket_number;
// Result:
// [
//     'number' => 'UTG-IT-2026-0045',
//     'department_code' => 'IT',
//     'year' => '2026',
//     'sequence' => 45,
//     'readable' => 'UTG-IT-2026-0045'
// ]
```

## Migration Notes

### From Old System
- Old format: `TKT-YYYY-XXXXXX`
- New format: `UTG-{DEPT_CODE}-{YEAR}-{SEQUENCE}`
- Existing tickets are automatically updated to new format
- No data loss during migration

### Future Years
- Sequences automatically reset on January 1st
- No manual intervention required
- Year changes are handled automatically

## Troubleshooting

### Common Issues

1. **Department Not Found**
   - Ensure department exists in database
   - Check department_id is valid
   - Verify department has a code

2. **Sequence Conflicts**
   - Database locks prevent conflicts
   - Automatic retry on concurrent requests
   - Unique constraints ensure integrity

3. **Format Validation**
   - Use `parseTicketNumber()` to validate format
   - Check for null return on invalid formats
   - Use regex pattern: `/^UTG-([A-Z]+)-(\d{4})-(\d{4})$/`

## API Reference

### Ticket::generateDepartmentTicketNumber($departmentId)
Generates a new ticket number for the specified department.

### Ticket::parseTicketNumber($ticketNumber)
Parses a ticket number into its components.

### DepartmentTicketSequence::getNextSequence($departmentId, $year)
Gets the next sequence number for a department in a specific year.

## Future Enhancements

1. **Custom Prefixes**: Allow department-specific prefixes
2. **Multiple Locations**: Support for multi-location numbering
3. **Priority Indicators**: Add priority codes to ticket numbers
4. **Bulk Operations**: Batch ticket generation with sequential numbers
